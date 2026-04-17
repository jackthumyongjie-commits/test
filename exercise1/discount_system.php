<?php

declare(strict_types=1);

interface DiscountInterface {
    public function applyDiscount(float $originalPrice): float;
}

class PercentageDiscount implements DiscountInterface {
    private float $percentage;

    public function __construct(float $percentage) {
        $this->percentage = $percentage;
    }

    public function applyDiscount(float $originalPrice): float {
        return $originalPrice * (1 - $this->percentage / 100);
    }
}

class FlatDiscount implements DiscountInterface {
    private float $amount;

    public function __construct(float $amount) {
        $this->amount = $amount;
    }

    public function applyDiscount(float $originalPrice): float {
        return max(0, $originalPrice - $this->amount);
    }
}

class NoDiscount implements DiscountInterface {
    public function applyDiscount(float $originalPrice): float {
        return $originalPrice;
    }
}

class PriceCalculator {
    private DiscountInterface $discountStrategy;

    public function __construct(DiscountInterface $discountStrategy) {
        $this->discountStrategy = $discountStrategy;
    }

    public function calculate(float $price): float {
        return $this->discountStrategy->applyDiscount($price);
    }

    public function setDiscountStrategy(DiscountInterface $discountStrategy): void {
        $this->discountStrategy = $discountStrategy;
    }
}

function formatMoney(float $amount): string {
    return 'RM ' . number_format($amount, 2);
}

$priceInput = $_POST['price'] ?? '500';
$strategy = $_POST['strategy'] ?? 'percentage';
$valueInput = $_POST['value'] ?? '10';

$price = is_numeric($priceInput) ? (float) $priceInput : 500.0;
$value = is_numeric($valueInput) ? (float) $valueInput : 10.0;

switch ($strategy) {
    case 'flat':
        $discountStrategy = new FlatDiscount($value);
        $strategyLabel = 'Flat Discount';
        break;
    case 'none':
        $discountStrategy = new NoDiscount();
        $strategyLabel = 'No Discount';
        break;
    case 'percentage':
    default:
        $discountStrategy = new PercentageDiscount($value);
        $strategyLabel = 'Percentage Discount';
        $strategy = 'percentage';
        break;
}

$calculator = new PriceCalculator($discountStrategy);
$finalPrice = $calculator->calculate($price);
$discountAmount = max(0, $price - $finalPrice);
$savingsPercent = $price > 0 ? ($discountAmount / $price) * 100 : 0;

$demoCalculator = new PriceCalculator(new PercentageDiscount(10));
$demoPercentage = $demoCalculator->calculate(500);
$demoCalculator->setDiscountStrategy(new FlatDiscount(50));
$demoFlat = $demoCalculator->calculate(500);
$demoCalculator->setDiscountStrategy(new NoDiscount());
$demoNone = $demoCalculator->calculate(500);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Discount System</title>
    <style>
        :root {
            --bg: #0f172a;
            --panel: rgba(15, 23, 42, 0.78);
            --panel-border: rgba(148, 163, 184, 0.18);
            --text: #e2e8f0;
            --muted: #94a3b8;
            --accent: #22c55e;
            --accent-2: #38bdf8;
            --shadow: 0 24px 70px rgba(2, 6, 23, 0.45);
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            font-family: Arial, Helvetica, sans-serif;
            color: var(--text);
            background:
                radial-gradient(circle at top left, rgba(56, 189, 248, 0.22), transparent 30%),
                radial-gradient(circle at bottom right, rgba(34, 197, 94, 0.18), transparent 35%),
                linear-gradient(135deg, #020617 0%, #0f172a 48%, #111827 100%);
        }

        .page {
            width: min(1100px, calc(100% - 32px));
            margin: 0 auto;
            padding: 40px 0 56px;
        }

        .hero {
            display: grid;
            gap: 16px;
            margin-bottom: 24px;
        }

        .badge {
            display: inline-flex;
            align-items: center;
            width: fit-content;
            padding: 8px 14px;
            border-radius: 999px;
            background: rgba(34, 197, 94, 0.12);
            color: #86efac;
            border: 1px solid rgba(34, 197, 94, 0.22);
            font-size: 0.9rem;
            letter-spacing: 0.04em;
            text-transform: uppercase;
        }

        h1 {
            margin: 0;
            font-size: clamp(2rem, 5vw, 4rem);
            line-height: 1.05;
        }

        .subtitle {
            max-width: 720px;
            margin: 0;
            color: var(--muted);
            font-size: 1rem;
            line-height: 1.7;
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(12, 1fr);
            gap: 18px;
        }

        .card {
            background: var(--panel);
            border: 1px solid var(--panel-border);
            border-radius: 24px;
            box-shadow: var(--shadow);
            backdrop-filter: blur(16px);
            overflow: hidden;
        }

        .card-body {
            padding: 24px;
        }

        .form-card {
            grid-column: span 5;
        }

        .result-card {
            grid-column: span 7;
        }

        .section-title {
            margin: 0 0 18px;
            font-size: 1.2rem;
        }

        .field {
            display: grid;
            gap: 8px;
            margin-bottom: 16px;
        }

        label {
            color: #cbd5e1;
            font-size: 0.95rem;
        }

        input,
        select,
        button {
            font: inherit;
        }

        input,
        select {
            width: 100%;
            border: 1px solid rgba(148, 163, 184, 0.22);
            background: rgba(15, 23, 42, 0.72);
            color: var(--text);
            padding: 14px 16px;
            border-radius: 14px;
            outline: none;
            transition: border-color 0.2s ease, transform 0.2s ease;
        }

        input:focus,
        select:focus {
            border-color: rgba(56, 189, 248, 0.85);
            transform: translateY(-1px);
        }

        .button-row {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
            margin-top: 8px;
        }

        button {
            border: 0;
            padding: 14px 18px;
            border-radius: 14px;
            cursor: pointer;
            font-weight: 700;
            transition: transform 0.2s ease, opacity 0.2s ease;
        }

        button:hover {
            transform: translateY(-1px);
        }

        .primary {
            background: linear-gradient(135deg, var(--accent), #16a34a);
            color: #052e16;
        }

        .ghost {
            background: transparent;
            color: var(--text);
            border: 1px solid rgba(148, 163, 184, 0.24);
        }

        .result-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 14px;
            margin-top: 18px;
        }

        .metric {
            padding: 18px;
            border-radius: 18px;
            background: rgba(15, 23, 42, 0.72);
            border: 1px solid rgba(148, 163, 184, 0.16);
        }

        .metric span {
            display: block;
            color: var(--muted);
            font-size: 0.88rem;
            margin-bottom: 8px;
        }

        .metric strong {
            font-size: 1.3rem;
        }

        .highlight {
            border-color: rgba(34, 197, 94, 0.36);
            background: linear-gradient(180deg, rgba(34, 197, 94, 0.14), rgba(15, 23, 42, 0.72));
        }

        .demo-list {
            display: grid;
            gap: 12px;
            margin-top: 18px;
        }

        .demo-item {
            display: flex;
            justify-content: space-between;
            gap: 16px;
            padding: 14px 16px;
            border-radius: 16px;
            background: rgba(15, 23, 42, 0.68);
            border: 1px solid rgba(148, 163, 184, 0.15);
        }

        .demo-item b {
            color: #f8fafc;
        }

        .demo-item span {
            color: var(--muted);
        }

        .footer-note {
            margin-top: 18px;
            color: var(--muted);
            font-size: 0.92rem;
            line-height: 1.6;
        }

        @media (max-width: 900px) {
            .form-card,
            .result-card {
                grid-column: span 12;
            }

            .result-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <main class="page">
        <section class="hero">
            <div class="badge">Discount Strategy Demo</div>
            <h1>Discount System</h1>
            <p class="subtitle">This page demonstrates the Strategy Pattern with percentage, flat, and no discount options. You can change the price and discount type below to test it directly in the browser.</p>
        </section>

        <section class="grid">
            <article class="card form-card">
                <div class="card-body">
                    <h2 class="section-title">Calculator</h2>
                    <form method="post">
                        <div class="field">
                            <label for="price">Original Price</label>
                            <input type="number" id="price" name="price" min="0" step="0.01" value="<?php echo htmlspecialchars((string) $price, ENT_QUOTES, 'UTF-8'); ?>">
                        </div>

                        <div class="field">
                            <label for="strategy">Discount Type</label>
                            <select id="strategy" name="strategy">
                                <option value="percentage" <?php echo $strategy === 'percentage' ? 'selected' : ''; ?>>Percentage Discount</option>
                                <option value="flat" <?php echo $strategy === 'flat' ? 'selected' : ''; ?>>Flat Discount</option>
                                <option value="none" <?php echo $strategy === 'none' ? 'selected' : ''; ?>>No Discount</option>
                            </select>
                        </div>

                        <div class="field">
                            <label for="value">Discount Value</label>
                            <input type="number" id="value" name="value" min="0" step="0.01" value="<?php echo htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8'); ?>">
                        </div>

                        <div class="button-row">
                            <button class="primary" type="submit">Calculate</button>
                            <button class="ghost" type="button" onclick="window.location.href=window.location.pathname;">Reset</button>
                        </div>
                    </form>
                </div>
            </article>

            <article class="card result-card">
                <div class="card-body">
                    <h2 class="section-title">Result</h2>
                    <div class="result-grid">
                        <div class="metric">
                            <span>Selected Strategy</span>
                            <strong><?php echo htmlspecialchars($strategyLabel, ENT_QUOTES, 'UTF-8'); ?></strong>
                        </div>
                        <div class="metric highlight">
                            <span>Final Price</span>
                            <strong><?php echo htmlspecialchars(formatMoney($finalPrice), ENT_QUOTES, 'UTF-8'); ?></strong>
                        </div>
                        <div class="metric">
                            <span>Discount Saved</span>
                            <strong><?php echo htmlspecialchars(formatMoney($discountAmount), ENT_QUOTES, 'UTF-8'); ?></strong>
                        </div>
                        <div class="metric">
                            <span>Effective Saving</span>
                            <strong><?php echo htmlspecialchars(number_format($savingsPercent, 2), ENT_QUOTES, 'UTF-8'); ?>%</strong>
                        </div>
                    </div>

                    <div class="demo-list">
                        <div class="demo-item">
                            <span>10% discount on RM 500</span>
                            <b><?php echo htmlspecialchars(formatMoney($demoPercentage), ENT_QUOTES, 'UTF-8'); ?></b>
                        </div>
                        <div class="demo-item">
                            <span>RM 50 flat discount on RM 500</span>
                            <b><?php echo htmlspecialchars(formatMoney($demoFlat), ENT_QUOTES, 'UTF-8'); ?></b>
                        </div>
                        <div class="demo-item">
                            <span>No discount on RM 500</span>
                            <b><?php echo htmlspecialchars(formatMoney($demoNone), ENT_QUOTES, 'UTF-8'); ?></b>
                        </div>
                    </div>

                    <p class="footer-note">The calculator keeps the original Strategy Pattern structure while adding a proper browser interface, safer numeric handling, and styled output.</p>
                </div>
            </article>
        </section>
    </main>
</body>
</html>