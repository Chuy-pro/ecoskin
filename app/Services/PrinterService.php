<?php

namespace App\Services;

use Mike42\Escpos\PrintConnectors\WindowsPrintConnector;
use Mike42\Escpos\Printer;
use App\Models\Order;
use Illuminate\Support\Facades\Log;

class PrinterService
{
    protected $printerName;

    public function __construct()
    {
        // Default printer name. User might need to share the printer as 'SPM-80330'
        $this->printerName = env('THERMAL_PRINTER_NAME', 'SPM-80330');
    }

    public function printOrder(Order $order)
    {
        try {
            $connector = new WindowsPrintConnector($this->printerName);
            $printer = new Printer($connector);

            /* Initialize */
            $printer->initialize();
            
            /* Header */
            $printer->setJustification(Printer::JUSTIFY_CENTER);
            $printer->selectPrintMode(Printer::MODE_DOUBLE_WIDTH | Printer::MODE_DOUBLE_HEIGHT);
            $printer->text("EcoSkin\n");
            $printer->selectPrintMode();
            $printer->text("Cosmética Natural & Artesanal\n");
            $printer->feed();

            /* Order Info */
            $printer->setJustification(Printer::JUSTIFY_LEFT);
            $printer->text("Ticket: #" . $order->id . "\n");
            $printer->text("Fecha: " . $order->created_at->format('d/m/Y H:i') . "\n");
            $printer->text("Cliente: " . $order->user->name . "\n");
            $printer->text("Pago: " . ucfirst(str_replace('_', ' ', $order->payment_method)) . "\n");
            $printer->text(str_repeat("-", 32) . "\n");

            /* Items Table */
            $printer->setEmphasis(true);
            $printer->text(sprintf("%-16s %3s %10s\n", "Producto", "Cant", "Total"));
            $printer->setEmphasis(false);
            
            foreach ($order->items as $item) {
                $name = substr($item->product->name, 0, 16);
                $line = sprintf(
                    "%-16s %3d %10s\n",
                    $name,
                    $item->quantity,
                    "$" . number_format($item->price * $item->quantity, 2)
                );
                $printer->text($line);
            }

            $printer->text(str_repeat("-", 32) . "\n");

            /* Total */
            $printer->setJustification(Printer::JUSTIFY_RIGHT);
            $printer->setEmphasis(true);
            $printer->selectPrintMode(Printer::MODE_DOUBLE_WIDTH);
            $printer->text("TOTAL: $" . number_format($order->total, 2) . "\n");
            $printer->selectPrintMode();
            $printer->setEmphasis(false);
            $printer->feed(2);

            /* Footer */
            $printer->setJustification(Printer::JUSTIFY_CENTER);
            $printer->text("¡Gracias por su compra!\n");
            $printer->text("Visítenos en www.ecoskin.com\n");
            $printer->feed(3);

            /* Cut the paper */
            $printer->cut();
            $printer->close();

            return true;
        } catch (\Exception $e) {
            Log::error("Printer Error: " . $e->getMessage());
            throw $e;
        }
    }
}
