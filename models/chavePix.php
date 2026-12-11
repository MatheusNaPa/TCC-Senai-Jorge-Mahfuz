<?php

require __DIR__ .'/../vendor/autoload.php';

use App\Pix\Payload;
use Mpdf\QrCode\QrCode;
use Mpdf\QrCode\Output\Png;

$valorTotal = (float) (getenv('PIX_AMOUNT') ?: 200.00); // Valor demonstrativo do servico // Valor total do serviço

    // Continue a lógica de geração do PIX
    $obPayload = (new Payload)->setPixKey(getenv('PIX_KEY') ?: 'chave-pix-exemplo')
                              ->setDescription(getenv('PIX_DESCRIPTION') ?: 'Pagamento para servico')
                              ->setMerchantName(getenv('PIX_MERCHANT_NAME') ?: 'BIRLACAR')
                              ->setMerchantCity(getenv('PIX_MERCHANT_CITY') ?: 'SAO PAULO')
                              ->setAmount($valorTotal)
                              ->setTxid(getenv('PIX_TXID') ?: 'BIRLACAR2025');

    // Gerar o QR code com o valor total
    $payloadQrCode = $obPayload->getPayload();
    $obQrCode = new QrCode($payloadQrCode);
    $image = (new Png)->output($obQrCode, 400);

// Dependencia instalada via Composer: mpdf/qrcode

?>
<head>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap');
 
body {
    font-family: 'Poppins', sans-serif;
    background-color: #ffffff;
    color: #333;
    margin: 0;
    padding: 0;
}
 
.container {
    max-width: 600px;
    margin: 50px auto;
    text-align: center;
    background-color: #f9f9f9;
    border: 2px solid #FFA500;
    border-radius: 16px;
    padding: 40px 20px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
}
 
h1 {
    color: #FF6A00;
    font-size: 2rem;
    margin-bottom: 30px;
}
 
.qrcode {
    margin: 20px auto;
    max-width: 300px;
}
 
.pix-code {
    margin-top: 30px;
    word-break: break-all;
    background: #fff3e0;
    border: 1px dashed #FF6A00;
    padding: 15px;
    font-size: 0.9rem;
    color: #444;
    border-radius: 8px;
    position: relative;
}
 
.pix-label {
    font-weight: 600;
    color: #FF6A00;
    margin-bottom: 8px;
    display: block;
}
 
.copy-btn {
    margin-top: 10px;
    background-color: #FF6A00;
    color: white;
    border: none;
    padding: 10px 18px;
    border-radius: 8px;
    font-size: 0.9rem;
    cursor: pointer;
    transition: background-color 0.3s;
}
 
.copy-btn:hover {
    background-color: #e55a00;
}
 
.copy-status {
    display: block;
    margin-top: 8px;
    font-size: 0.85rem;
    color: #28a745;
}
</style>



