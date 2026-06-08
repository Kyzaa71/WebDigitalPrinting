<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\DesignFile;
use App\Models\Payment;
use App\Models\OrderStatusHistory;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Services\FileUploadService;

class OrderController extends Controller
{
    public function __construct(protected FileUploadService $fileUpload) {}

    public function create()
    {
        $products = Product::available()->orderBy('category')->orderBy('name')->get();
        return view('customer.order.create', compact('products'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'customer_name'        => 'required|string|max:255',
            'customer_phone'       => 'required|string|max:20',
            'customer_email'       => 'nullable|email|max:255',
            'delivery_type'        => 'required|in:pickup,delivery',
            'delivery_address'     => 'required_if:delivery_type,delivery|nullable|string|max:500',
            'deadline'             => 'nullable|date|after:today',
            'notes'                => 'nullable|string|max:1000',
            'items'                => 'required|array|min:1',
            'items.*.product_id'   => 'required|exists:products,id',
            'items.*.quantity'     => 'required|integer|min:1',
            'items.*.finishing'    => 'nullable|in:tanpa_laminasi,laminasi_glossy,laminasi_doff,uv_glossy,lainnya',
            'items.*.width'        => 'nullable|numeric|min:1',
            'items.*.height'       => 'nullable|numeric|min:1',
            'items.*.notes'        => 'nullable|string|max:500',
            'design_files'         => 'nullable|array|max:10',
            'design_files.*'       => 'file|max:20480',  // Validasi mendalam dilakukan FileUploadService
        ], [
            'customer_name.required'       => 'Nama lengkap wajib diisi.',
            'customer_phone.required'      => 'Nomor WhatsApp wajib diisi.',
            'delivery_address.required_if' => 'Alamat pengiriman wajib diisi jika memilih delivery.',
            'items.required'               => 'Minimal pilih 1 produk.',
            'items.*.product_id.required'  => 'Produk wajib dipilih.',
            'items.*.quantity.required'    => 'Jumlah wajib diisi.',
            'items.*.quantity.min'         => 'Jumlah minimal 1.',
            'design_files.*.max'           => 'Ukuran file maksimal 20MB.',
        ]);

        DB::beginTransaction();
        try {
            $totalPrice = 0;
            $itemsData  = [];

            foreach ($request->items as $item) {
                $product   = Product::findOrFail($item['product_id']);
                $unitPrice = $product->price;

                if (in_array($product->category, ['banner', 'spanduk', 'sticker'])
                    && !empty($item['width']) && !empty($item['height'])) {
                    $m2        = ($item['width'] / 100) * ($item['height'] / 100);
                    $unitPrice = $product->price * $m2;
                }

                $subtotal    = $unitPrice * $item['quantity'];
                $totalPrice += $subtotal;
                $itemsData[] = [
                    'product'    => $product,
                    'item'       => $item,
                    'unit_price' => $unitPrice,
                    'subtotal'   => $subtotal,
                ];
            }

            $order = Order::create([
                'order_number'     => Order::generateOrderNumber(),
                'customer_name'    => $request->customer_name,
                'customer_phone'   => $request->customer_phone,
                'customer_email'   => $request->customer_email,
                'status'           => Order::STATUS_PENDING,
                'total_price'      => $totalPrice,
                'delivery_type'    => $request->delivery_type,
                'delivery_address' => $request->delivery_address,
                'deadline'         => $request->deadline,
                'notes'            => $request->notes,
            ]);

            foreach ($itemsData as $data) {
                OrderItem::create([
                    'order_id'     => $order->id,
                    'product_id'   => $data['product']->id,
                    'product_name' => $data['product']->name,
                    'unit_price'   => $data['unit_price'],
                    'quantity'     => $data['item']['quantity'],
                    'subtotal'     => $data['subtotal'],
                    'width'        => $data['item']['width']    ?? null,
                    'height'       => $data['item']['height']   ?? null,
                    'finishing'    => $data['item']['finishing'] ?? 'tanpa_laminasi',
                    'notes'        => $data['item']['notes']    ?? null,
                ]);
            }

            if ($request->hasFile('design_files')) {
                $savedFiles = $this->fileUpload->uploadDesignFiles(
                    $request->file('design_files'),
                    $order->id
                );
                foreach ($savedFiles as $fileData) {
                    DesignFile::create(array_merge($fileData, ['order_id' => $order->id]));
                }
            }

            Payment::create([
                'order_id'       => $order->id,
                'payment_method' => 'midtrans',
                'amount'         => $totalPrice,
                'status'         => 'unpaid',
            ]);

            OrderStatusHistory::create([
                'order_id'    => $order->id,
                'from_status' => null,
                'to_status'   => Order::STATUS_PENDING,
                'changed_by'  => null,
                'notes'       => 'Pesanan baru dibuat oleh customer.',
            ]);

            DB::commit();
            return redirect()->route('orders.success', $order->order_number)->with('success', 'Pesanan berhasil dibuat!');

        } catch (\InvalidArgumentException $e) {
            DB::rollBack();
            return back()->withInput()->with('error', $e->getMessage());
        } catch (\Throwable $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Terjadi kesalahan. Silakan coba lagi.');
        }
    }

    public function success(string $orderNumber)
    {
        $order = Order::where('order_number', $orderNumber)->with(['items', 'payment'])->firstOrFail();
        return view('customer.order.success', compact('order'));
    }
}