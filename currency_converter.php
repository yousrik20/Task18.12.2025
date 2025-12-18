<?php
// --- CONFIGURATION ---
// Replace 'YOUR_API_KEY' with the key you get from https://www.exchangerate-api.com/
$apiKey = 'e12fb580ff074b3ad62e2260'; 

$result_text = "";
$error = "";

if (isset($_POST['convert'])) {
    $from = $_POST['from_currency'];
    $to = $_POST['to_currency'];
    $amount = $_POST['amount'];

    if (is_numeric($amount) && $amount > 0) {
        // API URL for conversion
        $url = "https://v6.exchangerate-api.com/v6/{$apiKey}/pair/{$from}/{$to}/{$amount}";

        // Fetch data using file_get_contents or cURL
        $response = @file_get_contents($url);
        
        if ($response !== false) {
            $data = json_decode($response, true);
            
            if ($data['result'] === 'success') {
                $converted_amount = number_format($data['conversion_result'], 2);
                $rate = $data['conversion_rate'];
                $result_text = "{$amount} {$from} = <span class='text-primary'>{$converted_amount} {$to}</span>";
                $sub_text = "1 {$from} = {$rate} {$to}";
            } else {
                $error = "API Error: " . ($data['error-type'] ?? 'Unknown error');
            }
        } else {
            $error = "Unable to connect to the conversion service. Check your API key.";
        }
    } else {
        $error = "Please enter a valid amount.";
    }
}

// Common currency list for the dropdown
$currencies = ['USD', 'EUR', 'GBP', 'JPY', 'AUD', 'CAD', 'CHF', 'CNY', 'INR', 'BRL'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP Currency Converter</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; height: 100vh; display: flex; align-items: center; }
        .converter-card { max-width: 500px; width: 100%; margin: auto; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); }
    </style>
</head>
<body>

<div class="container">
    <div class="card converter-card p-4">
        <h3 class="text-center mb-4">Currency Converter</h3>
        
        <form method="POST">
            <div class="mb-3">
                <label class="form-label">Amount</label>
                <input type="number" step="0.01" name="amount" class="form-control" placeholder="0.00" value="<?= $_POST['amount'] ?? '1.00' ?>" required>
            </div>

            <div class="row mb-3">
                <div class="col">
                    <label class="form-label">From</label>
                    <select name="from_currency" class="form-select">
                        <?php foreach($currencies as $curr): ?>
                            <option value="<?= $curr ?>" <?= (isset($_POST['from_currency']) && $_POST['from_currency'] == $curr) ? 'selected' : ($curr == 'USD' ? 'selected' : '') ?>><?= $curr ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col">
                    <label class="form-label">To</label>
                    <select name="to_currency" class="form-select">
                        <?php foreach($currencies as $curr): ?>
                            <option value="<?= $curr ?>" <?= (isset($_POST['to_currency']) && $_POST['to_currency'] == $curr) ? 'selected' : ($curr == 'EUR' ? 'selected' : '') ?>><?= $curr ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <button type="submit" name="convert" class="btn btn-primary w-100 py-2">Convert Now</button>
        </form>

        <hr>

        <?php if ($result_text): ?>
            <div class="alert alert-light border text-center">
                <h4 class="mb-1"><?= $result_text ?></h4>
                <small class="text-muted"><?= $sub_text ?></small>
            </div>
        <?php endif; ?>

        <?php if ($error): ?>
            <div class="alert alert-danger text-center"><?= $error ?></div>
        <?php endif; ?>
    </div>
</div>

</body>
</html>