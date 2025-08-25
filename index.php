<?php
// Funkce pro získání aktuálního kurzu EUR/CZK z ČNB (příklad pevného kurzu, lze upravit pro reálné API)
function getExchangeRate($currency = 'EUR') {
    $url = 'https://www.cnb.cz/cs/financni_trhy/devizovy_trh/kurzy_devizoveho_trhu/denni_kurz.txt';
    $data = @file_get_contents($url);
    if ($data === false) {
        return 24.5; // fallback
    }
    $lines = explode("\n", $data);
    foreach ($lines as $line) {
        $parts = explode('|', $line);
        // Format: kód měny|země|měna|množství|kód|kurz
        if (count($parts) >= 5 && trim($parts[3]) == $currency) {
            // Kurz je v posledním sloupci, množství je ve čtvrtém
            $amount = floatval(str_replace(',', '.', $parts[2]));
            $rate = floatval(str_replace(',', '.', $parts[4]));
            // Výsledný kurz za 1 jednotku měny
            return $rate / $amount;
        }
    }
    return 24.5; // fallback
}

// Po odeslání formuláře
$submitted = false;
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = htmlspecialchars($_POST['name']);
    $email = htmlspecialchars($_POST['email']);
    $product = htmlspecialchars($_POST['product']);
    $price = floatval($_POST['price']);
    $quantity = intval($_POST['quantity']);
    $total = $price * $quantity;
    $vat = $total * 0.21;
    $total_with_vat = $total + $vat;
    $exchangeRate = getExchangeRate();
    $total_eur = round($total_with_vat / $exchangeRate, 2);
    $submitted = true;
}
?>
<!DOCTYPE html>
<html lang="cs">
<head>
<meta charset="UTF-8">
<title>Objednávkový formulář</title>
<style>
    body {
        font-family: 'Segoe UI', 'Roboto', Arial, sans-serif;
        background: linear-gradient(135deg, #e9ecef 0%, #f8fafc 100%);
        margin: 0;
        min-height: 100vh;
        overflow-x: hidden;
        }
        .container {
        max-width: 520px;
        margin: 60px auto;
        padding: 32px 28px;
        background: #fff;
        border-radius: 18px;
        box-shadow: 0 8px 32px rgba(0,0,0,0.12), 0 1.5px 4px rgba(0,0,0,0.07);
        border: 1px solid #e3e7ed;
        position: relative;
        overflow: hidden;
        animation: fadeInUp 1s cubic-bezier(.77,0,.175,1);
        }
        .container:before {
        content: "";
        position: absolute;
        top: -60px; left: -60px;
        width: 180px; height: 180px;
        background: radial-gradient(circle, #007BFF33 0%, transparent 70%);
        z-index: 0;
        animation: pulseBg 2.5s infinite alternate;
        }
        @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(40px);}
        to { opacity: 1; transform: translateY(0);}
        }
        @keyframes pulseBg {
        0% { opacity: 0.7; transform: scale(1);}
        100% { opacity: 1; transform: scale(1.12);}
        }
        h1, h2 {
        text-align: center;
        font-weight: 700;
        letter-spacing: 1px;
        color: #222;
        margin-bottom: 18px;
        margin-top: 0;
        position: relative;
        z-index: 1;
        animation: fadeIn 1.2s;
        }
        @keyframes fadeIn {
        from { opacity: 0;}
        to { opacity: 1;}
        }
        form {
        position: relative;
        z-index: 2;
        }
        form label {
        display: block;
        margin-top: 16px;
        font-size: 1rem;
        color: #444;
        font-weight: 500;
        opacity: 1;
        transform: translateX(0);
        transition: color 0.3s, letter-spacing 0.3s;
        letter-spacing: 0.5px;
        }
        form input {
        width: 100%;
        padding: 12px 14px;
        margin-top: 7px;
        box-sizing: border-box;
        border-radius: 8px;
        border: 1.5px solid #d1d9e6;
        background: #f7f9fc;
        font-size: 1rem;
        transition: border-color 0.25s, box-shadow 0.35s, background 0.25s;
        box-shadow: 0 2px 12px rgba(0,123,255,0.04);
        position: relative;
        z-index: 1;
        }
        form input:focus {
        border-color: #007BFF;
        background: #fff;
        box-shadow: 0 0 0 4px #007BFF22, 0 2px 12px rgba(0,123,255,0.08);
        outline: none;
        animation: inputPulse 0.5s;
        }
        @keyframes inputPulse {
        0% { box-shadow: 0 0 0 0 #007BFF22;}
        50% { box-shadow: 0 0 0 8px #007BFF33;}
        100% { box-shadow: 0 0 0 4px #007BFF22;}
        }
        form input:not(:focus):not(:placeholder-shown) {
        background: #eaf4ff;
        border-color: #90caf9;
        }
        form input:disabled, form input[readonly] {
        background: #f1f3f6;
        color: #aaa;
        border-color: #e3e7ed;
        }
        button {
        margin-top: 22px;
        padding: 12px;
        width: 100%;
        background: linear-gradient(90deg, #007BFF 0%, #0056b3 100%);
        color: #fff;
        border: none;
        border-radius: 8px;
        font-size: 1.1rem;
        font-weight: 600;
        cursor: pointer;
        box-shadow: 0 2px 8px rgba(0,123,255,0.08);
        transition: background 0.2s, box-shadow 0.2s, transform 0.15s;
        animation: fadeIn 1.2s;
        }
        button:hover {
        background: linear-gradient(90deg, #0056b3 0%, #007BFF 100%);
        box-shadow: 0 4px 16px rgba(0,123,255,0.12);
        transform: scale(1.04);
        }
        .summary {
        background: #f7f9fc;
        border-radius: 10px;
        padding: 18px 16px;
        box-shadow: 0 1px 4px rgba(0,0,0,0.04);
        margin-top: 18px;
        animation: fadeInUp 1s;
        }
        .summary p {
        margin: 10px 0;
        font-size: 1.05rem;
        color: #333;
        border-bottom: 1px solid #e3e7ed;
        padding-bottom: 6px;
        position: relative;
        overflow: hidden;
        }
        .summary p:last-child {
        border-bottom: none;
        }
        .summary p strong {
        color: #007BFF;
        font-weight: 600;
        transition: color 0.3s;
        }
        .summary p:hover strong {
        color: #0056b3;
        }
        @media (max-width: 600px) {
        .container {
            padding: 18px 8px;
            max-width: 98vw;
        }
        h1, h2 { font-size: 1.3rem; }
        }
    </style>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script><
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function(){
    function updateTotal() {
        let price = parseFloat($("#price").val()) || 0;
        let quantity = parseInt($("#quantity").val()) || 1;
        let total = price * quantity;
        $("#totalPrice").val(total.toFixed(2));
    }

    $("#price, #quantity").on("input", updateTotal);
    updateTotal();

    $("#orderForm").on("submit", function(e){
        if($("#price").val() <= 0 || $("#quantity").val() <= 0){
            alert("Cena a počet musí být větší než 0!");
            e.preventDefault();
        }
    });
});
</script>
</head>
<body>
<div class="container">
    <h1>Objednávkový formulář</h1>
    <?php if (!$submitted) : ?>
    <form id="orderForm" method="post" autocomplete="off"></form>
        <label>Jméno:</label>
        <input type="text" name="name" id="name" required>
        <label>Email:</label>
        <input type="email" name="email" id="email" required>
        <label>Produkt:</label>
        <input type="text" name="product" id="product" required>
        <label>Cena (Kč):</label>
        <input type="number" name="price" id="price" min="0" step="0.01" required>
        <label>Počet kusů:</label>
        <input type="number" name="quantity" id="quantity" min="1" value="1" required>
        <label>Celková cena (Kč):</label>
        <input type="text" id="totalPrice" readonly>
        <button type="submit" id="submitBtn">Odeslat objednávku</button>
    </form>
    <script>
    $(document).ready(function(){
        // Animace vstupů při focusu
        $("form input").on("focus", function(){
            $(this).css("box-shadow", "0 0 0 6px #007BFF33");
        }).on("blur", function(){
            $(this).css("box-shadow", "");
        });

        // Validace emailu
        function isValidEmail(email) {
            return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
        }

        // Validace jména (alespoň 2 znaky)
        function isValidName(name) {
            return name.length >= 2;
        }

        // Validace produktu (alespoň 2 znaky)
        function isValidProduct(product) {
            return product.length >= 2;
        }

        // Animace submit tlačítka
        $("#submitBtn").on("mouseenter", function(){
            $(this).css("transform", "scale(1.07)");
        }).on("mouseleave", function(){
            $(this).css("transform", "scale(1)");
        });

        // Animace containeru při načtení
        $(".container").css({opacity:0, transform:"translateY(40px)"}).animate({opacity:1, transform:"translateY(0)"}, 700);

        // Top validace při odeslání
        $("#orderForm").on("submit", function(e){
            let name = $("#name").val().trim();
            let email = $("#email").val().trim();
            let product = $("#product").val().trim();
            let price = parseFloat($("#price").val());
            let quantity = parseInt($("#quantity").val());

            let errors = [];
            if(!isValidName(name)) errors.push("Jméno musí mít alespoň 2 znaky.");
            if(!isValidEmail(email)) errors.push("Zadejte platný email.");
            if(!isValidProduct(product)) errors.push("Produkt musí mít alespoň 2 znaky.");
            if(price <= 0 || isNaN(price)) errors.push("Cena musí být větší než 0.");
            if(quantity <= 0 || isNaN(quantity)) errors.push("Počet kusů musí být větší než 0.");

            if(errors.length > 0){
                let msg = errors.join("\n");
                // Animace chybové hlášky
                $("<div>")
                    .addClass("errorMsg")
                    .text(msg)
                    .css({
                        background:"#ffebee",
                        color:"#c62828",
                        padding:"12px",
                        borderRadius:"8px",
                        margin:"12px 0",
                        fontWeight:"600",
                        boxShadow:"0 2px 8px #c6282822",
                        animation:"shake 0.5s"
                    })
                    .insertBefore("#orderForm")
                    .delay(2500)
                    .fadeOut(600, function(){ $(this).remove(); });
                e.preventDefault();
            }
        });

        // Shake animace pro errorMsg
        $("<style>@keyframes shake{0%{transform:translateX(0);}20%{transform:translateX(-8px);}40%{transform:translateX(8px);}60%{transform:translateX(-8px);}80%{transform:translateX(8px);}100%{transform:translateX(0);}}</style>").appendTo("head");
    });
    </script>
    <?php else: ?>
    <div class="summary">
        <h2>Rekapitulace objednávky</h2>
        <p><strong>Jméno:</strong> <?= $name ?></p>
        <p><strong>Email:</strong> <?= $email ?></p>
        <p><strong>Produkt:</strong> <?= $product ?></p>
        <p><strong>Počet kusů:</strong> <?= $quantity ?></p>
        <p><strong>Cena bez DPH:</strong> <?= number_format($total,2) ?> Kč</p>
        <p><strong>DPH (21%):</strong> <?= number_format($vat,2) ?> Kč</p>
        <p><strong>Celkem s DPH:</strong> <?= number_format($total_with_vat,2) ?> Kč</p>
        <p><strong>Kurz EUR:</strong> <?= number_format($exchangeRate,2) ?> Kč</p>
        <p><strong>Celkem bez DPH v EUR:</strong> <?= number_format($total / $exchangeRate, 2) ?> €</p>
        <p><strong>Celkem s DPH v EUR:</strong> <?= number_format($total_with_vat / $exchangeRate, 2) ?> €</p>
    </div>
    <?php endif; ?>
</div></div>
</body>
</html>
