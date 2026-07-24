<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice #{{ $order->order_number }} - TechZone LK</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['Inter', 'sans-serif'] },
                    colors: { primary: '#a855f7', secondary: '#ec4899', darkbg: '#0b0b14' }
                }
            }
        }
    </script>
    <style>
        body { background-color: #f3f4f6; }
        
        /* Print Styles */
        @media print {
            body { background-color: white; }
            .no-print { display: none !important; }
            .print-container {
                box-shadow: none !important;
                border: none !important;
                margin: 0 !important;
                padding: 0 !important;
                width: 100% !important;
                max-width: 100% !important;
            }
            .print-bg {
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
        }
        
        /* Custom Decorative Elements */
        .invoice-bg {
            background: url('data:image/svg+xml;utf8,<svg width="100" height="100" viewBox="0 0 100 100" xmlns="http://www.w3.org/2000/svg"><path d="M0,0 L100,0 L100,100 Z" fill="%23f9fafb" opacity="0.5"/></svg>') no-repeat top right;
            background-size: 50% 50%;
        }
    </style>
</head>
<body class="antialiased text-gray-800">

    
    <div class="no-print bg-white border-b border-gray-200 sticky top-0 z-50 shadow-sm">
        <div class="max-w-5xl mx-auto px-4 py-4 flex justify-between items-center">
            <a href="{{ route('my-orders') }}" class="text-gray-500 hover:text-primary font-bold flex items-center gap-2 transition-colors">
                <i class="fa-solid fa-arrow-left"></i> Back to Orders
            </a>
            <div class="flex gap-3">
                <button onclick="window.print()" class="bg-gradient-to-r from-primary to-secondary text-white px-6 py-2.5 rounded-lg font-bold shadow-lg shadow-primary/30 hover:scale-105 transition-transform flex items-center gap-2">
                    <i class="fa-solid fa-print"></i> Print Invoice
                </button>
            </div>
        </div>
    </div>

    
    <div class="max-w-4xl mx-auto my-10 px-4">
        
        <div class="print-container invoice-bg bg-white rounded-3xl shadow-2xl border border-gray-100 overflow-hidden relative">
            
            
            <div class="h-3 w-full bg-gradient-to-r from-primary via-purple-500 to-secondary print-bg"></div>
            
            <div class="p-8 md:p-12">
                
                <div class="flex flex-col md:flex-row justify-between items-start mb-12 gap-8">
                    
                    <div>
                        <div class="flex items-center gap-3 mb-4">
                            <div class="w-12 h-12 bg-gradient-to-br from-primary to-secondary rounded-xl flex items-center justify-center text-white print-bg">
                                <i class="fa-solid fa-microchip text-2xl"></i>
                            </div>
                            <h1 class="text-3xl font-black tracking-tight text-gray-900">TechZone <span class="text-primary">LK</span></h1>
                        </div>
                        <p class="text-gray-500 text-sm leading-relaxed">
                            No 123, Galle Road,<br>
                            Colombo 04, Sri Lanka<br>
                            +94 77 123 4567<br>
                            support@techzonelk.com
                        </p>
                    </div>

                    
                    <div class="text-left md:text-right">
                        <h2 class="text-4xl font-black text-gray-200 uppercase tracking-widest mb-2 print-bg">INVOICE</h2>
                        <div class="inline-block bg-gray-50 rounded-xl p-4 border border-gray-100">
                            <div class="grid grid-cols-2 gap-x-8 gap-y-2 text-sm">
                                <span class="text-gray-500 font-medium">Invoice No:</span>
                                <span class="font-bold text-gray-900">{{ $order->order_number }}</span>
                                
                                <span class="text-gray-500 font-medium">Date:</span>
                                <span class="font-bold text-gray-900">{{ $order->created_at->format('M d, Y') }}</span>
                                
                                <span class="text-gray-500 font-medium">Status:</span>
                                @if($order->status == 'pending')
                                    <span class="font-bold text-yellow-500 uppercase tracking-wider text-xs bg-yellow-50 px-2 py-1 rounded print-bg">Pending</span>
                                @elseif($order->status == 'processing')
                                    <span class="font-bold text-blue-500 uppercase tracking-wider text-xs bg-blue-50 px-2 py-1 rounded print-bg">Processing</span>
                                @elseif($order->status == 'completed')
                                    <span class="font-bold text-green-500 uppercase tracking-wider text-xs bg-green-50 px-2 py-1 rounded print-bg">Completed</span>
                                @else
                                    <span class="font-bold text-gray-500 uppercase tracking-wider text-xs bg-gray-50 px-2 py-1 rounded print-bg">{{ $order->status }}</span>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <hr class="border-gray-100 mb-10">

                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-10 mb-12">
                    
                    <div>
                        <h3 class="text-xs font-bold text-primary uppercase tracking-widest mb-4">Billed To</h3>
                        <h4 class="text-xl font-bold text-gray-900 mb-1">{{ $order->user->name }}</h4>
                        <p class="text-gray-500 text-sm mb-1">{{ $order->user->email }}</p>
                        <p class="text-gray-500 text-sm leading-relaxed">
                            {{ explode(' | ', $order->shipping_address)[0] ?? 'Address Not Provided' }}<br>
                            {{ explode(' | ', $order->shipping_address)[1] ?? '' }}
                        </p>
                    </div>
                    
                    
                    <div class="md:text-right">
                        <h3 class="text-xs font-bold text-primary uppercase tracking-widest mb-4">Payment Method</h3>
                        <p class="font-bold text-gray-900 mb-1 capitalize">{{ $order->payment->payment_method ?? 'Cash on Delivery' }}</p>
                        @if($order->payment && $order->payment->transaction_id)
                            <p class="text-gray-500 text-sm mb-2">Txn ID: {{ $order->payment->transaction_id }}</p>
                        @endif
                        
                        @if($order->payment && $order->payment->payment_status == 'completed')
                            <div class="inline-flex items-center gap-2 bg-green-50 text-green-600 px-3 py-1.5 rounded-lg border border-green-100 text-sm font-bold print-bg">
                                <i class="fa-solid fa-check-circle"></i> Paid
                            </div>
                        @else
                            <div class="inline-flex items-center gap-2 bg-yellow-50 text-yellow-600 px-3 py-1.5 rounded-lg border border-yellow-100 text-sm font-bold print-bg">
                                <i class="fa-solid fa-clock"></i> Payment Pending
                            </div>
                        @endif
                    </div>
                </div>

                
                <div class="mb-12 overflow-hidden rounded-2xl border border-gray-100">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-gray-50 print-bg text-xs uppercase tracking-wider text-gray-500">
                                <th class="py-4 px-6 font-bold">Item Description</th>
                                <th class="py-4 px-6 font-bold text-center">Qty</th>
                                <th class="py-4 px-6 font-bold text-right">Unit Price</th>
                                <th class="py-4 px-6 font-bold text-right">Total</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach($order->items as $item)
                            <tr class="hover:bg-gray-50/50 transition-colors">
                                <td class="py-4 px-6">
                                    <div class="font-bold text-gray-900">{{ $item->product->name }}</div>
                                    <div class="text-xs text-gray-400 mt-1">{{ $item->product->category->name ?? 'Electronics' }}</div>
                                </td>
                                <td class="py-4 px-6 text-center font-medium text-gray-700">
                                    {{ $item->quantity }}
                                </td>
                                <td class="py-4 px-6 text-right font-medium text-gray-700">
                                    LKR {{ number_format($item->price, 2) }}
                                </td>
                                <td class="py-4 px-6 text-right font-bold text-gray-900">
                                    LKR {{ number_format($item->price * $item->quantity, 2) }}
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                
                <div class="flex flex-col md:flex-row justify-between items-start md:items-end gap-8">
                    
                    <div class="bg-gray-50 p-5 rounded-2xl border border-gray-100 w-full md:w-1/2">
                        <h4 class="text-sm font-bold text-gray-900 mb-2 flex items-center gap-2"><i class="fa-solid fa-comment-dots text-primary"></i> Thank you for your business!</h4>
                        <p class="text-xs text-gray-500 leading-relaxed">
                            If you have any questions concerning this invoice, use the following contact information:<br>
                            support@techzonelk.com | +94 77 123 4567
                        </p>
                    </div>
                    
                    
                    <div class="w-full md:w-auto min-w-[300px]">
                        <div class="flex justify-between items-center py-3 border-b border-gray-100">
                            <span class="text-gray-500 font-medium">Subtotal</span>
                            <span class="text-gray-900 font-bold">LKR {{ number_format($order->total_amount, 2) }}</span>
                        </div>
                        <div class="flex justify-between items-center py-3 border-b border-gray-100">
                            <span class="text-gray-500 font-medium">Shipping</span>
                            <span class="text-gray-900 font-bold">Free</span>
                        </div>
                        <div class="flex justify-between items-center py-4 mt-2 bg-gradient-to-r from-gray-50 to-gray-100 px-4 rounded-xl border border-gray-200 print-bg">
                            <span class="text-gray-900 font-black text-lg uppercase tracking-wide">Total Amount</span>
                            <span class="text-primary font-black text-2xl">LKR {{ number_format($order->total_amount, 2) }}</span>
                        </div>
                    </div>
                </div>

            </div>
            
            
            <div class="bg-gray-900 text-gray-400 text-center py-6 text-xs print-bg">
                <p>This is a computer generated invoice and requires no signature.</p>
                <p class="mt-1">&copy; {{ date('Y') }} TechZone LK. All Rights Reserved.</p>
            </div>
            
        </div>
    </div>
    
</body>
</html>
