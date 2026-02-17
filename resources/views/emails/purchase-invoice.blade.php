<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>POS Invoice</title>
</head>

<body style="margin:0;padding:20px;
font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,Arial,sans-serif;">

@php
$currency = match($Purchases->business?->currency){
    'INR' => '₹',
    'USD' => '$',
    default => '₹',
};
@endphp

<table width="100%" cellpadding="0" cellspacing="0">
<tr>
<td align="center">

<!-- MAIN CARD -->
<table width="100%" cellpadding="0" cellspacing="0"
style="max-width:420px;background:#020617;border-radius:22px;
padding:24px;border:1px solid #1e293b;color:#e5e7eb;">

<!-- TITLE -->
<tr>
<td align="center" style="font-size:22px;font-weight:800;padding-bottom:18px;">
POS INVOICE
</td>
</tr>

<!-- META -->
<tr>
<td>
<table width="100%" cellpadding="0" cellspacing="0"
style="background:#020617;border-radius:14px;padding:14px;border:1px solid #1e293b;">
<tr>
<td style="font-size:11px;color:#94a3b8;">
<b>INVOICE NO</b><br>{{ $Purchases->reference }}
</td>
<td align="right" style="font-size:11px;color:#94a3b8;">
<b>DATE</b><br>{{ $Purchases->purchase_date->format('d M Y') }}
</td>
</tr>
<tr>
<td style="padding-top:8px;font-size:11px;color:#94a3b8;">
<b>CUSTOMER</b><br>{{ $Purchases->supplier->name }}
</td>
<td align="right" style="padding-top:8px;">
<span style="background:#1e40af;color:#dbeafe;
padding:3px 10px;border-radius:999px;
font-size:10px;font-weight:700;">
{{ strtoupper($Purchases->payment_status) }}
</span>
</td>
</tr>
</table>
</td>
</tr>

<!-- ITEMS -->
<tr><td style="padding-top:18px;">
<table width="100%" cellpadding="0" cellspacing="0">
<tr style="font-size:11px;color:#94a3b8;">
<th align="left">PRODUCT</th>
<th align="center">QTY</th>
<th align="right">PRICE</th>
<th align="right">SUBTOTAL</th>
</tr>

@foreach($Purchases->purchaseitems as $item)
<tr>
<td style="padding:10px 0;border-top:1px solid #1e293b;">
<b>{{ $item->product->product_name }}</b><br>
<span style="font-size:10px;color:#64748b;">
{{ $item->product->code ?? 'N/A' }}
</span>
</td>
<td align="center" style="border-top:1px solid #1e293b;">
{{ $item->quantity }}
</td>
<td align="right" style="border-top:1px solid #1e293b;">
{{ $currency }}{{ number_format($item->unit_price,2) }}
</td>
<td align="right" style="border-top:1px solid #1e293b;font-weight:700;">
{{ $currency }}{{ number_format($item->subtotal,2) }}
</td>
</tr>
@endforeach
</table>
</td></tr>

@php
$subtotal = $Purchases->purchaseitems->sum(fn($i)=>$i->unit_price*$i->quantity);
$discount = $Purchases->discount ?? 0;
$tax = $Purchases->tax ?? 0;
$shipping = $Purchases->shipping ?? 0;

$discountamount = ($subtotal*$discount)/100;
$after = $subtotal-$discountamount;
$taxamount = ($after*$tax)/100;
$grandtotal = $after+$taxamount+$shipping;
@endphp

<!-- SUMMARY -->
<tr><td style="padding-top:18px;">
<table width="100%" cellpadding="0" cellspacing="0">

<!-- BOX 1 -->
<tr>
<td style="background:#0f172a;border-radius:14px;padding:14px;">
<table width="100%" style="font-size:12px;">
<tr><td>Tax ({{ (int)$tax }}%)</td><td align="right">+ {{ $currency }}{{ number_format($taxamount,2) }}</td></tr>
<tr><td>Discount ({{ (int)$discount }}%)</td><td align="right">- {{ $currency }}{{ number_format($discountamount,2) }}</td></tr>
<tr><td>Shipping</td><td align="right">+ {{ $currency }}{{ number_format($shipping,2) }}</td></tr>
<tr>
<td style="padding-top:8px;font-size:16px;font-weight:800;">Total</td>
<td align="right" style="padding-top:8px;font-size:16px;font-weight:800;">
{{ $currency }}{{ number_format($grandtotal,2) }}
</td>
</tr>
</table>
</td>
</tr>

<tr><td height="10"></td></tr>

<!-- BOX 2 -->
<tr>
<td style="background:#0f172a;border-radius:14px;padding:14px;">
<table width="100%" style="font-size:13px;">
<tr style="color:#4ade80;">
<td><b>Paid</b></td>
<td align="right">{{ $currency }}{{ number_format($Purchases->paid_amount,2) }}</td>
</tr>
<tr style="color:#fb7185;">
<td><b>Due</b></td>
<td align="right">{{ $currency }}{{ number_format($Purchases->due_amount,2) }}</td>
</tr>
</table>
</td>
</tr>

</table>
</td></tr>

<!-- FOOTER -->
<tr>
<td align="center" style="padding-top:16px;font-size:10px;color:#64748b;">
Mobile: 9376550796<br>
Printed on {{ now()->format('d-m-Y H:i') }}
</td>
</tr>

</table>
</td>
</tr>
</table>

</body>
</html>
