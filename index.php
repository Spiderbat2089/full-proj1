<?php

$errors = [];
$result = null;

$name = $_POST['name'] ?? '';
$grossIncome = $_POST['gross_income'] ?? '';
$totalDeductions = $_POST['total_deductions'] ?? '';

function formatMoney($amount)
{
    return '$' . number_format($amount, 2);
}

if (isset($_SERVER['REQUEST_METHOD']) && $_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!is_numeric($grossIncome)) {
        $errors[] = "Gross income must be a number.";
    }

    if (!is_numeric($totalDeductions)) {
        $errors[] = "Total deductions must be a number.";
    }

    if (empty($errors)) {
        $grossIncome = (float)$grossIncome;
        $totalDeductions = (float)$totalDeductions;

        if ($grossIncome < 0) {
            $errors[] = "Gross income cannot be negative.";
        }

        if ($totalDeductions < 0) {
            $errors[] = "Total deductions cannot be negative.";
        }

        if (empty($errors)) {
            $standardDeduction = 15000;

            if ($totalDeductions < $standardDeduction) {
                $deductionsUsed = $standardDeduction;
            } else {
                $deductionsUsed = $totalDeductions;
            }

            $adjustedGrossIncome = $grossIncome - $deductionsUsed;

            if ($adjustedGrossIncome < 0) {
                $adjustedGrossIncome = 0;
            }

            $tax10 = 0;
            $tax12 = 0;
            $tax22 = 0;
            $tax24 = 0;
            $tax32 = 0;
            $tax35 = 0;
            $tax37 = 0;

            if ($adjustedGrossIncome > 0) {
                if ($adjustedGrossIncome > 11925) {
                    $tax10 = 11925 * 0.10;
                } else {
                    $tax10 = $adjustedGrossIncome * 0.10;
                }
            }

            if ($adjustedGrossIncome > 11600) {
                if ($adjustedGrossIncome > 47150) {
                    $tax12 = (48475 - 11925) * 0.12;
                } else {
                    $tax12 = ($adjustedGrossIncome - 11925) * 0.12;
                }
            }

            if ($adjustedGrossIncome > 48475) {
                if ($adjustedGrossIncome > 103350) {
                    $tax22 = (103350 - 48475) * 0.22;
                } else {
                    $tax22 = ($adjustedGrossIncome - 48475) * 0.22;
                }
            }

            if ($adjustedGrossIncome > 103350) {
                if ($adjustedGrossIncome > 197300) {
                    $tax24 = (197300 - 103350) * 0.24;
                } else {
                    $tax24 = ($adjustedGrossIncome - 103350) * 0.24;
                }
            }

            if ($adjustedGrossIncome > 197300) {
                if ($adjustedGrossIncome > 250525) {
                    $tax32 = (250525 - 197300) * 0.32;
                } else {
                    $tax32 = ($adjustedGrossIncome - 197300) * 0.32;
                }
            }

            if ($adjustedGrossIncome > 250525) {
                if ($adjustedGrossIncome > 626350) {
                    $tax35 = (626350 - 250525) * 0.35;
                } else {
                    $tax35 = ($adjustedGrossIncome - 250525) * 0.35;
                }
            }

            if ($adjustedGrossIncome > 626350) {
                $tax37 = ($adjustedGrossIncome - 626350) * 0.37;
            }

            $totalTaxes = $tax10 + $tax12 + $tax22 + $tax24 + $tax32 + $tax35 + $tax37;

            if ($grossIncome > 0) {
                $percentGross = ($totalTaxes / $grossIncome) * 100;
            } else {
                $percentGross = 0;
            }

            if ($adjustedGrossIncome > 0) {
                $percentAGI = ($totalTaxes / $adjustedGrossIncome) * 100;
            } else {
                $percentAGI = 0;
            }

            $result = [
                'name' => htmlspecialchars($name, ENT_QUOTES, 'UTF-8'),
                'grossIncome' => $grossIncome,
                'totalDeductions' => $deductionsUsed,
                'adjustedGrossIncome' => $adjustedGrossIncome,
                'tax10' => $tax10,
                'tax12' => $tax12,
                'tax22' => $tax22,
                'tax24' => $tax24,
                'tax32' => $tax32,
                'tax35' => $tax35,
                'tax37' => $tax37,
                'totalTaxes' => $totalTaxes,
                'percentGross' => $percentGross,
                'percentAGI' => $percentAGI
            ];
        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Totally Real Federal Income Tax Calculator</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            padding: 20px;
        }

        .container {
            background: white;
            margin: auto;
            padding: 20px;
        }

        label {
            display: block;
            margin-top: 10px;
            font-weight: bold;
        }

        input {
            width: 100%;
            padding: 8px;
            margin-top: 5px;
            margin-bottom: 10px;
            box-sizing: border-box;
        }

        button {
            padding: 10px 15px;
            background-color: blue;
            color: white;
            border: none;
            cursor: pointer;
        }

        .errors {
            color: red;
            margin-top: 15px;
        }

        .results {
            margin-top: 20px;
            line-height: 1.8;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Totally Real Federal Income Tax Calculator</h1>
        <p><strong>Do use this for real tax purposes.</strong></p>

        <form method="post" action="">
            <label for="name">Name</label>
            <input type="text" name="name" id="name" value="<?= htmlspecialchars($name, ENT_QUOTES, 'UTF-8') ?>" required>

            <label for="gross_income">Gross Income</label>
            <input type="text" name="gross_income" id="gross_income" value="<?= htmlspecialchars((string)$grossIncome, ENT_QUOTES, 'UTF-8') ?>" required>

            <label for="total_deductions">Total Deductions</label>
            <input type="text" name="total_deductions" id="total_deductions" value="<?= htmlspecialchars((string)$totalDeductions, ENT_QUOTES, 'UTF-8') ?>" required>

            <button type="submit">Calculate Taxes</button>
        </form>

        <?php if (!empty($errors)): ?>
            <div class="errors">
                <ul>
                    <?php foreach ($errors as $error): ?>
                        <li><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <?php if ($result): ?>
            <div class="results">
                <h2> Totally Real Tax Calculator Results for <?= $result['name'] ?></h2>

                <p>Gross Income : <?= formatMoney($result['grossIncome']) ?></p>
                <p>Total Deductions : <?= formatMoney($result['totalDeductions']) ?></p>
                <p>Adjusted Gross Income : <?= formatMoney($result['adjustedGrossIncome']) ?></p>

                <p>Taxes Owed at 10% bracket : <?= formatMoney($result['tax10']) ?></p>
                <p>Taxes Owed at 12% bracket : <?= formatMoney($result['tax12']) ?></p>
                <p>Taxes Owed at 22% bracket : <?= formatMoney($result['tax22']) ?></p>
                <p>Taxes Owed at 24% bracket : <?= formatMoney($result['tax24']) ?></p>
                <p>Taxes Owed at 32% bracket : <?= formatMoney($result['tax32']) ?></p>
                <p>Taxes Owed at 35% bracket : <?= formatMoney($result['tax35']) ?></p>
                <p>Taxes Owed at 37% bracket : <?= formatMoney($result['tax37']) ?></p>

                <p>Total Taxes Owed : <?= formatMoney($result['totalTaxes']) ?></p>
                <p>Taxes Owed as percentage of gross income: <?= number_format($result['percentGross'], 2) ?>%</p>
                <p>Taxes Owed as percentage of adjusted gross income: <?= number_format($result['percentAGI'], 2) ?>%</p>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>