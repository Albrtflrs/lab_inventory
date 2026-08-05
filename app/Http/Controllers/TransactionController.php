<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Transaction;
use App\Models\User;
use App\Models\Notification;
use Illuminate\Http\Request;
use Inertia\Inertia;

class TransactionController extends Controller
{
    /**
     * Show the borrow form (Student)
     */
    public function createBorrow()
    {
        $items = Item::with('category')
            ->where('quantity', '>', 0)
            ->get();

        $pendingBorrows = Transaction::with(['item', 'item.category'])
            ->where('user_id', auth()->id())
            ->where('type', 'borrow')
            ->where('status', 'pending')
            ->latest()
            ->get();

        return Inertia::render('Transactions/Borrow', [
            'items' => $items,
            'pendingBorrows' => $pendingBorrows,
        ]);
    }

    /**
     * Store a borrow request (Student submits)
     */
    public function storeBorrow(Request $request)
    {
        $validated = $request->validate([
            'item_id' => 'required|exists:items,id',
            'quantity' => 'required|integer|min:1',
        ]);

        $item = Item::findOrFail($validated['item_id']);

        if ($item->quantity < $validated['quantity']) {
            return back()->withErrors([
                'quantity' => 'Not enough stock available. Only ' . $item->quantity . ' left.'
            ]);
        }

        $transaction = Transaction::create([
            'user_id' => auth()->id(),
            'item_id' => $item->id,
            'type' => 'borrow',
            'quantity' => $validated['quantity'],
            'borrowed_at' => now(),
            'status' => 'pending',
            'notes' => $request->notes ?? null,
        ]);

        // Send notification to ALL teachers/admins
        $teachers = User::where('role', 'teacher')->get();
        foreach ($teachers as $teacher) {
            $this->sendNotification(
                $teacher->id,
                auth()->id(),
                'borrow_request',
                'New Borrow Request',
                auth()->user()->name . ' requested to borrow ' . $validated['quantity'] . 'x ' . $item->name,
                route('pending.borrows'),
                $transaction->id  // pass transaction ID
            );
        }

        return redirect()->route('items.index')->with('success', 'Borrow request submitted! Waiting for teacher approval.');
    }

    /**
     * Teacher: View all pending borrow requests
     */
    public function pendingBorrows()
    {
        $pendingBorrows = Transaction::with(['user', 'item', 'item.category'])
            ->where('type', 'borrow')
            ->where('status', 'pending')
            ->latest()
            ->get();

        return Inertia::render('Transactions/PendingBorrows', [
            'pendingBorrows' => $pendingBorrows,
        ]);
    }

    /**
     * Teacher: Approve a borrow request
     */
    public function approveBorrow(Transaction $transaction)
    {
        if ($transaction->type !== 'borrow' || $transaction->status !== 'pending') {
            return back()->with('error', 'This transaction cannot be approved.');
        }

        $item = Item::findOrFail($transaction->item_id);

        if ($item->quantity < $transaction->quantity) {
            return back()->with('error', 'Not enough stock available for this item.');
        }

        $item->decrement('quantity', $transaction->quantity);
        $this->updateItemStatus($item);

        $transaction->update([
            'status' => 'approved',
        ]);

        // Mark the teacher's pending notification for this borrow as read
        Notification::where('user_id', auth()->id())
            ->where('transaction_id', $transaction->id)
            ->where('type', 'borrow_request')
            ->update(['is_read' => true, 'read_at' => now()]);

        // Send notification to the student
        $this->sendNotification(
            $transaction->user_id,
            auth()->id(),
            'borrow_approved',
            'Borrow Request Approved',
            'Your request for ' . $transaction->quantity . 'x ' . $item->name . ' has been approved.',
            route('history'),
            $transaction->id
        );

        return redirect()->route('pending.borrows')->with('success', 'Borrow request approved! Stock updated.');
    }

    /**
     * Teacher: Reject a borrow request
     */
    public function rejectBorrow(Transaction $transaction)
    {
        if ($transaction->type !== 'borrow' || $transaction->status !== 'pending') {
            return back()->with('error', 'This transaction cannot be rejected.');
        }

        $item = Item::findOrFail($transaction->item_id);

        $transaction->update([
            'status' => 'rejected',
        ]);

        // Mark the teacher's pending notification for this borrow as read
        Notification::where('user_id', auth()->id())
            ->where('transaction_id', $transaction->id)
            ->where('type', 'borrow_request')
            ->update(['is_read' => true, 'read_at' => now()]);

        // Send notification to the student
        $this->sendNotification(
            $transaction->user_id,
            auth()->id(),
            'borrow_rejected',
            'Borrow Request Rejected',
            'Your request for ' . $transaction->quantity . 'x ' . $item->name . ' has been rejected.',
            route('borrow.create'),
            $transaction->id
        );

        return redirect()->route('pending.borrows')->with('success', 'Borrow request rejected.');
    }

    /**
     * Show the return form (Student views their approved items)
     */
    public function createReturn()
    {
        $borrowedItems = Transaction::with(['item', 'item.category'])
            ->where('user_id', auth()->id())
            ->where('type', 'borrow')
            ->where('status', 'approved')
            ->whereNull('returned_at')
            ->get();

        $pendingReturns = Transaction::with(['item', 'item.category'])
            ->where('user_id', auth()->id())
            ->where('type', 'return')
            ->where('status', 'pending')
            ->whereNull('returned_at')
            ->get();

        return Inertia::render('Transactions/Return', [
            'borrowedItems' => $borrowedItems,
            'pendingReturns' => $pendingReturns,
        ]);
    }

    /**
     * Store a return request (Student submits)
     */
    public function storeReturn(Request $request)
    {
        $validated = $request->validate([
            'transaction_id' => 'required|exists:transactions,id',
        ]);

        $originalTransaction = Transaction::findOrFail($validated['transaction_id']);

        if ($originalTransaction->user_id !== auth()->id()) {
            abort(403, 'You cannot return this item.');
        }

        if ($originalTransaction->status !== 'approved' || $originalTransaction->returned_at !== null) {
            return back()->withErrors(['transaction_id' => 'This item cannot be returned.']);
        }

        $item = Item::findOrFail($originalTransaction->item_id);

        $returnTransaction = Transaction::create([
            'user_id' => auth()->id(),
            'item_id' => $originalTransaction->item_id,
            'type' => 'return',
            'quantity' => $originalTransaction->quantity,
            'borrowed_at' => $originalTransaction->borrowed_at,
            'status' => 'pending',
            'notes' => 'Return request submitted.',
        ]);

        $originalTransaction->update([
            'returned_at' => now(),
            'status' => 'pending_return',
        ]);

        // Send notification to ALL teachers/admins
        $teachers = User::where('role', 'teacher')->get();
        foreach ($teachers as $teacher) {
            $this->sendNotification(
                $teacher->id,
                auth()->id(),
                'return_request',
                'New Return Request',
                auth()->user()->name . ' requested to return ' . $originalTransaction->quantity . 'x ' . $item->name,
                route('pending.returns'),
                $returnTransaction->id  // pass the RETURN transaction ID
            );
        }

        return redirect()->route('return.create')->with('success', 'Return request submitted! Waiting for teacher approval.');
    }

    /**
     * Teacher: View all pending return requests
     */
    public function pendingReturns()
    {
        $pendingReturns = Transaction::with(['user', 'item', 'item.category'])
            ->where('type', 'return')
            ->where('status', 'pending')
            ->latest()
            ->get();

        return Inertia::render('Transactions/PendingReturns', [
            'pendingReturns' => $pendingReturns,
        ]);
    }

    /**
     * Teacher: Approve a return request
     */
    public function approveReturn(Transaction $transaction)
    {
        if ($transaction->type !== 'return' || $transaction->status !== 'pending') {
            return back()->with('error', 'This transaction cannot be approved.');
        }

        $item = Item::findOrFail($transaction->item_id);

        $item->increment('quantity', $transaction->quantity);
        $this->updateItemStatus($item);

        $transaction->update([
            'status' => 'returned',
            'returned_at' => now(),
        ]);

        // Mark the teacher's pending notification for this return as read
        Notification::where('user_id', auth()->id())
            ->where('transaction_id', $transaction->id)
            ->where('type', 'return_request')
            ->update(['is_read' => true, 'read_at' => now()]);

        // Update original borrow transaction
        $originalBorrow = Transaction::where('user_id', $transaction->user_id)
            ->where('item_id', $transaction->item_id)
            ->where('type', 'borrow')
            ->where('quantity', $transaction->quantity)
            ->where('status', 'pending_return')
            ->first();

        if ($originalBorrow) {
            $originalBorrow->update([
                'status' => 'returned',
                'returned_at' => now(),
            ]);
        }

        // Send notification to the student
        $this->sendNotification(
            $transaction->user_id,
            auth()->id(),
            'return_approved',
            'Return Request Approved',
            'Your return request for ' . $transaction->quantity . 'x ' . $item->name . ' has been approved.',
            route('history'),
            $transaction->id
        );

        return redirect()->route('pending.returns')->with('success', 'Return request approved! Stock updated.');
    }

    /**
     * Teacher: Reject a return request
     */
    public function rejectReturn(Transaction $transaction)
    {
        if ($transaction->type !== 'return' || $transaction->status !== 'pending') {
            return back()->with('error', 'This transaction cannot be rejected.');
        }

        $transaction->update([
            'status' => 'rejected',
        ]);

        // Mark the teacher's pending notification for this return as read
        Notification::where('user_id', auth()->id())
            ->where('transaction_id', $transaction->id)
            ->where('type', 'return_request')
            ->update(['is_read' => true, 'read_at' => now()]);

        // Revert the original borrow
        $originalBorrow = Transaction::where('user_id', $transaction->user_id)
            ->where('item_id', $transaction->item_id)
            ->where('type', 'borrow')
            ->where('quantity', $transaction->quantity)
            ->where('status', 'pending_return')
            ->first();

        if ($originalBorrow) {
            $originalBorrow->update([
                'status' => 'approved',
                'returned_at' => null,
            ]);
        }

        // Send notification to the student
        $this->sendNotification(
            $transaction->user_id,
            auth()->id(),
            'return_rejected',
            'Return Request Rejected',
            'Your return request for ' . $transaction->quantity . 'x ' . $item->name . ' has been rejected.',
            route('return.create'),
            $transaction->id
        );

        return redirect()->route('pending.returns')->with('success', 'Return request rejected.');
    }

    /**
     * Display transaction history
     */
    public function history()
    {
        $user = auth()->user();
        $isTeacher = $user->role === 'teacher';

        $query = Transaction::with(['user', 'item', 'item.category']);

        if (!$isTeacher) {
            $query->where('user_id', $user->id);
        }

        $transactions = $query->latest()->paginate(20);

        return Inertia::render('Transactions/History', [
            'transactions' => $transactions,
        ]);
    }

    /**
     * Helper: Update item status based on quantity
     */
    private function updateItemStatus($item)
    {
        if ($item->quantity <= 0) {
            $item->status = 'out_of_stock';
        } elseif ($item->quantity <= $item->low_stock_threshold) {
            $item->status = 'low';
        } else {
            $item->status = 'in_stock';
        }
        $item->save();
    }

/**
 * Send notification to a user
 */
private function sendNotification($userId, $senderId, $type, $title, $message, $link = null, $transactionId = null)
{
    Notification::create([
        'user_id'        => $userId,
        'sender_id'      => $senderId,
        'transaction_id' => $transactionId,
        'type'           => $type,
        'title'          => $title,
        'message'        => $message,
        'link'           => $link,
        'is_read'        => false,
    ]);
}
}