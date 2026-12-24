<?php

namespace App\Http\Controllers;

use App\Models\{AdminNotification, OrderItem, OrderReturn};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class ReturnRequestController extends Controller
{
    public function store(Request $request, OrderItem $orderItem)
    {
        $customerId = auth('customer')->id();
        $order = $orderItem->order;

        abort_unless($order && $order->customer_id === $customerId, 404);

        if (!$order->canReturn()) {
            return response()->json(['message' => 'The return window for this order is closed.'], 422);
        }

        $v = $request->validate([
            'type' => 'required|in:return,exchange',
            'return_reason_id' => ['required', Rule::exists('return_reasons', 'id')->where('is_active', 1)],
            'details' => 'nullable|string|max:1000',
            'refund_method' => 'required_if:type,return|nullable|in:upi,qr,bank',
            'upi_id' => 'required_if:refund_method,upi|nullable|string|max:100',
            'qr_image' => 'required_if:refund_method,qr|nullable|image|max:2048',
            'bank_name' => 'required_if:refund_method,bank|nullable|string|max:100',
            'account_name' => 'required_if:refund_method,bank|nullable|string|max:100',
            'account_number' => 'required_if:refund_method,bank|nullable|digits_between:6,20',
            'ifsc_code' => ['required_if:refund_method,bank', 'nullable', 'regex:/^[A-Za-z]{4}0[A-Za-z0-9]{6}$/'],
            'bank_branch' => 'nullable|string|max:100',
            'account_type' => 'nullable|in:savings,current,salary',
        ]);

        if ($request->hasFile('qr_image')) {
            $v['qr_image'] = $request->file('qr_image')->store('order-returns/qr', 'public');
        }

        $return = DB::transaction(function () use ($orderItem, $order, $customerId, $v) {
            OrderItem::whereKey($orderItem->id)->lockForUpdate()->first();

            if (OrderReturn::where('order_item_id', $orderItem->id)->exists()) {
                return null;
            }

            return OrderReturn::create($v + [
                'order_id' => $order->id,
                'order_item_id' => $orderItem->id,
                'customer_id' => $customerId,
                'status' => 'pending',
            ]);
        });

        if (!$return) {
            return response()->json(['message' => 'A request already exists for this item.'], 422);
        }

        $ref = 'RET-' . str_pad($return->id, 4, '0', STR_PAD_LEFT);

        AdminNotification::notify([
            'type' => 'return',
            'title' => 'New return request',
            'message' => $ref . ' raised for order #' . $order->order_number . '.',
            'reference' => '#' . $ref,
            'icon' => 'fa-undo',
            'url' => route('admin.order-returns.show', $return->id),
            'link_text' => 'View Return',
        ]);

        return response()->json(['message' => 'Your request has been submitted.']);
    }
}