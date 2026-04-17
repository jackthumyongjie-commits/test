<?php

declare(strict_types=1);

function formatMoney(float $amount): string
{
    return 'RM ' . number_format($amount, 2);
}

function formatPercent(float $rate): string
{
    return number_format($rate * 100, 2) . '%';
}

function readFloat(mixed $value, float $default): float
{
    return is_numeric($value) ? (float) $value : $default;
}

function readInt(mixed $value, int $default): int
{
    return is_numeric($value) ? (int) $value : $default;
}

// 基类
class LoanCalculator
{
    protected float $carPrice;
    protected float $interestRate;

    public function __construct(float $carPrice, float $interestRate)
    {
        if ($carPrice <= 0) {
            throw new InvalidArgumentException('Car price must be greater than zero.');
        }

        if ($interestRate < 0) {
            throw new InvalidArgumentException('Interest rate cannot be negative.');
        }

        $this->carPrice = $carPrice;
        $this->interestRate = $interestRate;
    }

    protected function calculateFromPrincipal(float $principal, int $years, ?float $interestRate = null): float
    {
        if ($years <= 0) {
            throw new InvalidArgumentException('Loan term must be at least 1 year.');
        }

        $appliedInterestRate = $interestRate ?? $this->interestRate;
        $totalRepayment = $principal + ($principal * $appliedInterestRate * $years);

        return $totalRepayment / ($years * 12);
    }

    // 计算每月还款
    public function calculateMonthlyPayment(int $years): float
    {
        return $this->calculateFromPrincipal($this->carPrice, $years);
    }

    public function getTotalRepayment(int $years): float
    {
        return $this->calculateMonthlyPayment($years) * $years * 12;
    }
}

// CIMB
class CIMBLoan extends LoanCalculator
{
    private const DOWN_PAYMENT_RATE = 0.10;

    public function getDownPaymentAmount(): float
    {
        return $this->carPrice * self::DOWN_PAYMENT_RATE;
    }

    public function getLoanAmount(): float
    {
        return $this->carPrice - $this->getDownPaymentAmount();
    }

    public function calculateMonthlyPayment(int $years): float
    {
        return $this->calculateFromPrincipal($this->getLoanAmount(), $years);
    }
}

// Maybank
class MaybankLoan extends LoanCalculator
{
    public function getEffectiveInterestRate(int $years): float
    {
        return $years > 7 ? $this->interestRate + 0.005 : $this->interestRate;
    }

    public function calculateMonthlyPayment(int $years): float
    {
        return $this->calculateFromPrincipal($this->carPrice, $years, $this->getEffectiveInterestRate($years));
    }
}

$selectedBank = strtolower((string) ($_POST['bank'] ?? 'cimb'));
$carPrice = readFloat($_POST['car_price'] ?? null, 50000.0);
$years = readInt($_POST['years'] ?? null, 5);
$years = max(1, min(9, $years));

$defaultRate = 0.03;

try {
    if ($selectedBank === 'maybank') {
        $calculator = new MaybankLoan($carPrice, $defaultRate);
        $bankName = 'Maybank';
        $bankTag = 'Flexible tenor';
        $monthlyPayment = $calculator->calculateMonthlyPayment($years);
        $loanAmount = $carPrice;
        $downPayment = 0.0;
        $effectiveRate = $calculator->getEffectiveInterestRate($years);
    } else {
        $selectedBank = 'cimb';
        $calculator = new CIMBLoan($carPrice, $defaultRate);
        $bankName = 'CIMB';
        $bankTag = '10% down payment';
        $monthlyPayment = $calculator->calculateMonthlyPayment($years);
        $loanAmount = $calculator->getLoanAmount();
        $downPayment = $calculator->getDownPaymentAmount();
        $effectiveRate = $defaultRate;
    }

    $totalRepayment = $monthlyPayment * $years * 12;
    $totalInterest = max(0, $totalRepayment - $loanAmount);
    $effectiveMonthlyRate = $effectiveRate / 12;
} catch (Throwable $exception) {
    $selectedBank = 'cimb';
    $bankName = 'CIMB';
    $bankTag = '10% down payment';
    $monthlyPayment = 0.0;
    $loanAmount = 0.0;
    $downPayment = 0.0;
    $totalRepayment = 0.0;
    $totalInterest = 0.0;
    $effectiveRate = $defaultRate;
    $effectiveMonthlyRate = $defaultRate / 12;
    $errorMessage = $exception->getMessage();
}

$scenarioCards = [
    [
        'label' => 'CIMB Monthly',
        'value' => (new CIMBLoan(50000, 0.03))->calculateMonthlyPayment(5),
        'meta' => 'RM 50,000 over 5 years',
    ],
    [
        'label' => 'Maybank Monthly',
        'value' => (new MaybankLoan(50000, 0.03))->calculateMonthlyPayment(8),
        'meta' => 'RM 50,000 over 8 years',
    ],
    [
        'label' => 'CIMB Down Payment',
        'value' => (new CIMBLoan(50000, 0.03))->getDownPaymentAmount(),
        'meta' => '10% of RM 50,000',
    ],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Loan Calculator</title>
    <style>
        :root {
            --bg: #f2f6fb;
            --panel: #ffffff;
            --panel-soft: #f8fbff;
            --panel-border: #d7e0ea;
            --text: #10233e;
            --muted: #64748b;
            --accent: #0b3a6e;
            --accent-2: #1d4ed8;
            --success: #0f766e;
            --warning: #b45309;
            --shadow: 0 12px 35px rgba(15, 23, 42, 0.08);
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            color: var(--text);
            font-family: "Segoe UI", Arial, sans-serif;
            background: linear-gradient(180deg, #f8fbff 0%, var(--bg) 100%);
        }

        body::before {
            content: "";
            position: fixed;
            inset: 0;
            pointer-events: none;
            background:
                radial-gradient(circle at top left, rgba(29, 78, 216, 0.10), transparent 28%),
                radial-gradient(circle at top right, rgba(11, 58, 110, 0.08), transparent 26%);
        }

        .page {
            width: min(1240px, calc(100% - 32px));
            margin: 0 auto;
            padding: 28px 0 56px;
            position: relative;
            z-index: 1;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
            padding: 16px 20px;
            margin-bottom: 22px;
            border: 1px solid var(--panel-border);
            border-radius: 20px;
            background: rgba(255, 255, 255, 0.92);
            box-shadow: var(--shadow);
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .brand-mark {
            width: 42px;
            height: 42px;
            border-radius: 12px;
            background: linear-gradient(135deg, var(--accent), var(--accent-2));
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.22);
        }

        .brand-text {
            display: grid;
            gap: 2px;
        }

        .brand-text strong {
            font-size: 1rem;
            color: #0f172a;
        }

        .brand-text span {
            font-size: 0.84rem;
            color: var(--muted);
        }

        .topbar-meta {
            color: var(--muted);
            font-size: 0.92rem;
        }

        .hero {
            display: grid;
            gap: 16px;
            margin-bottom: 24px;
        }

        .eyebrow {
            display: inline-flex;
            align-items: center;
            width: fit-content;
            padding: 8px 14px;
            border-radius: 999px;
            border: 1px solid rgba(11, 58, 110, 0.16);
            background: rgba(29, 78, 216, 0.06);
            color: var(--accent);
            letter-spacing: 0.06em;
            text-transform: uppercase;
            font-size: 0.82rem;
            font-weight: 700;
        }

        h1 {
            margin: 0;
            font-size: clamp(2.2rem, 5vw, 4.3rem);
            line-height: 1.02;
            letter-spacing: -0.03em;
            color: #0f172a;
            font-family: Georgia, "Times New Roman", serif;
        }

        .subtitle {
            max-width: 760px;
            margin: 0;
            color: #4b5563;
            font-size: 1rem;
            line-height: 1.8;
        }

        .layout {
            display: grid;
            grid-template-columns: repeat(12, minmax(0, 1fr));
            gap: 18px;
        }

        .card {
            background: var(--panel);
            border: 1px solid var(--panel-border);
            border-radius: 22px;
            box-shadow: var(--shadow);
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
            font-size: 1.08rem;
            letter-spacing: 0.01em;
            color: #0f172a;
        }

        .section-kicker {
            display: block;
            margin-bottom: 6px;
            color: var(--accent-2);
            font-size: 0.82rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.08em;
        }

        .field {
            display: grid;
            gap: 8px;
            margin-bottom: 16px;
        }

        label {
            color: #334155;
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
            border: 1px solid #cbd5e1;
            background: #ffffff;
            color: var(--text);
            padding: 14px 16px;
            border-radius: 14px;
            outline: none;
            transition: border-color 0.2s ease, transform 0.2s ease, box-shadow 0.2s ease;
        }

        input:focus,
        select:focus {
            border-color: rgba(29, 78, 216, 0.8);
            box-shadow: 0 0 0 4px rgba(29, 78, 216, 0.12);
            transform: translateY(-1px);
        }

        .button-row {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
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
            background: linear-gradient(135deg, var(--accent), var(--accent-2));
            color: #ffffff;
        }

        .ghost {
            background: #ffffff;
            color: var(--text);
            border: 1px solid #cbd5e1;
        }

        .result-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            margin-bottom: 18px;
            padding-bottom: 14px;
            border-bottom: 1px solid #e2e8f0;
        }

        .bank-pill {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 12px;
            border-radius: 999px;
            background: rgba(11, 58, 110, 0.06);
            border: 1px solid rgba(11, 58, 110, 0.14);
            color: var(--accent);
            font-size: 0.88rem;
            font-weight: 600;
        }

        .finance-table {
            margin-top: 18px;
            border: 1px solid #dbe4ee;
            border-radius: 18px;
            overflow: hidden;
            background: #ffffff;
        }

        .finance-row {
            display: grid;
            grid-template-columns: 1.1fr 1fr;
            gap: 16px;
            padding: 14px 16px;
            border-top: 1px solid #e8eef5;
        }

        .finance-row:first-child {
            border-top: 0;
            background: var(--panel-soft);
            font-weight: 700;
        }

        .finance-label {
            color: var(--muted);
        }

        .finance-value {
            text-align: right;
            color: #0f172a;
            font-weight: 600;
        }

        .result-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 14px;
        }

        .metric {
            padding: 18px;
            border-radius: 18px;
            background: linear-gradient(180deg, #ffffff, #f8fbff);
            border: 1px solid #dde6f0;
        }

        .metric span {
            display: block;
            color: var(--muted);
            font-size: 0.88rem;
            margin-bottom: 8px;
        }

        .metric strong {
            font-size: 1.35rem;
            color: #0f172a;
        }

        .metric.highlight {
            border-color: rgba(29, 78, 216, 0.2);
            background: linear-gradient(180deg, rgba(29, 78, 216, 0.06), #ffffff);
        }

        .summary {
            margin-top: 18px;
            display: grid;
            gap: 12px;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            gap: 16px;
            padding: 14px 16px;
            border-radius: 16px;
            background: #ffffff;
            border: 1px solid #dbe4ee;
        }

        .summary-row span {
            color: var(--muted);
        }

        .summary-row strong {
            color: #0f172a;
        }

        .note {
            margin-top: 18px;
            color: var(--muted);
            font-size: 0.92rem;
            line-height: 1.7;
        }

        .bank-disclaimer {
            margin-top: 18px;
            padding: 16px;
            border-radius: 16px;
            background: rgba(11, 58, 110, 0.05);
            border: 1px solid rgba(11, 58, 110, 0.14);
            color: #334155;
            line-height: 1.7;
        }

        .scenario-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 14px;
            margin-top: 18px;
        }

        .scenario-card {
            padding: 16px;
            border-radius: 18px;
            background: linear-gradient(180deg, #ffffff, #f8fbff);
            border: 1px solid #dbe4ee;
        }

        .scenario-card span {
            display: block;
            color: var(--muted);
            margin-bottom: 10px;
            font-size: 0.88rem;
        }

        .scenario-card strong {
            display: block;
            font-size: 1.2rem;
            margin-bottom: 6px;
            color: #0f172a;
        }

        .scenario-card small {
            color: var(--muted);
        }

        .error-banner {
            margin-top: 16px;
            padding: 14px 16px;
            border-radius: 16px;
            background: rgba(239, 68, 68, 0.08);
            border: 1px solid rgba(239, 68, 68, 0.18);
            color: #b91c1c;
        }

        @media (max-width: 980px) {
            .form-card,
            .result-card {
                grid-column: span 12;
            }

            .scenario-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 640px) {
            .page {
                width: min(100% - 20px, 1180px);
                padding: 24px 0 40px;
            }

            .result-grid {
                grid-template-columns: 1fr;
            }

            .summary-row {
                flex-direction: column;
            }

            .result-header {
                flex-direction: column;
                align-items: flex-start;
            }

            .topbar {
                flex-direction: column;
                align-items: flex-start;
            }

            .finance-row {
                grid-template-columns: 1fr;
            }

            .finance-value {
                text-align: left;
            }
        }
    </style>
</head>
<body>
    <main class="page">
        <header class="topbar">
            <div class="brand">
                <div class="brand-mark"></div>
                <div class="brand-text">
                    <strong>Northbridge Bank</strong>
                    <span>Retail Auto Finance</span>
                </div>
            </div>
            <div class="topbar-meta">Business hours: 9:00 AM - 5:00 PM | Customer Care: 1800-88-XXXX</div>
        </header>

        <section class="hero">
            <div class="eyebrow">Auto Finance Calculator</div>
            <h1>Car Loan Estimate</h1>
            <p class="subtitle">Estimate your monthly installment, down payment, and total repayment using bank-style loan rules. CIMB applies a 10% down payment, while Maybank adjusts the annual rate for longer tenures.</p>
        </section>

        <section class="layout">
            <article class="card form-card">
                <div class="card-body">
                    <span class="section-kicker">Application Form</span>
                    <h2 class="section-title">Loan Details</h2>
                    <form method="post">
                        <div class="field">
                            <label for="car_price">Car Price</label>
                            <input type="number" id="car_price" name="car_price" min="1" step="0.01" value="<?php echo htmlspecialchars((string) $carPrice, ENT_QUOTES, 'UTF-8'); ?>">
                        </div>

                        <div class="field">
                            <label for="years">Loan Tenure (Years)</label>
                            <input type="number" id="years" name="years" min="1" max="9" step="1" value="<?php echo htmlspecialchars((string) $years, ENT_QUOTES, 'UTF-8'); ?>">
                        </div>

                        <div class="field">
                            <label for="bank">Bank</label>
                            <select id="bank" name="bank">
                                <option value="cimb" <?php echo $selectedBank === 'cimb' ? 'selected' : ''; ?>>CIMB</option>
                                <option value="maybank" <?php echo $selectedBank === 'maybank' ? 'selected' : ''; ?>>Maybank</option>
                            </select>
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
                    <div class="result-header">
                        <div>
                            <span class="section-kicker">Indicative Offer</span>
                            <h2 class="section-title" style="margin: 0;">Repayment Summary</h2>
                        </div>
                        <div class="bank-pill"><?php echo htmlspecialchars($bankName . ' · ' . $bankTag, ENT_QUOTES, 'UTF-8'); ?></div>
                    </div>

                    <div class="result-grid">
                        <div class="metric highlight">
                            <span>Monthly Payment</span>
                            <strong><?php echo htmlspecialchars(formatMoney($monthlyPayment), ENT_QUOTES, 'UTF-8'); ?></strong>
                        </div>
                        <div class="metric">
                            <span>Effective Interest</span>
                            <strong><?php echo htmlspecialchars(formatPercent($effectiveRate), ENT_QUOTES, 'UTF-8'); ?></strong>
                        </div>
                        <div class="metric">
                            <span>Total Repayment</span>
                            <strong><?php echo htmlspecialchars(formatMoney($totalRepayment), ENT_QUOTES, 'UTF-8'); ?></strong>
                        </div>
                        <div class="metric">
                            <span>Total Interest</span>
                            <strong><?php echo htmlspecialchars(formatMoney($totalInterest), ENT_QUOTES, 'UTF-8'); ?></strong>
                        </div>
                    </div>

                    <div class="summary">
                        <div class="summary-row">
                            <span>Loan Amount</span>
                            <strong><?php echo htmlspecialchars(formatMoney($loanAmount), ENT_QUOTES, 'UTF-8'); ?></strong>
                        </div>
                        <div class="summary-row">
                            <span>Down Payment</span>
                            <strong><?php echo htmlspecialchars(formatMoney($downPayment), ENT_QUOTES, 'UTF-8'); ?></strong>
                        </div>
                        <div class="summary-row">
                            <span>Monthly Interest Rate</span>
                            <strong><?php echo htmlspecialchars(formatPercent($effectiveMonthlyRate), ENT_QUOTES, 'UTF-8'); ?></strong>
                        </div>
                    </div>

                    <div class="finance-table" aria-label="Loan breakdown">
                        <div class="finance-row">
                            <div>Bank Statement Item</div>
                            <div class="finance-value">Amount</div>
                        </div>
                        <div class="finance-row">
                            <div class="finance-label">Vehicle Price</div>
                            <div class="finance-value"><?php echo htmlspecialchars(formatMoney($carPrice), ENT_QUOTES, 'UTF-8'); ?></div>
                        </div>
                        <div class="finance-row">
                            <div class="finance-label">Approved Loan</div>
                            <div class="finance-value"><?php echo htmlspecialchars(formatMoney($loanAmount), ENT_QUOTES, 'UTF-8'); ?></div>
                        </div>
                        <div class="finance-row">
                            <div class="finance-label">Estimated Total Interest</div>
                            <div class="finance-value"><?php echo htmlspecialchars(formatMoney($totalInterest), ENT_QUOTES, 'UTF-8'); ?></div>
                        </div>
                    </div>

                    <?php if (isset($errorMessage)): ?>
                        <div class="error-banner"><?php echo htmlspecialchars($errorMessage, ENT_QUOTES, 'UTF-8'); ?></div>
                    <?php endif; ?>

                    <div class="bank-disclaimer">All figures are estimates for comparison only. Final approval, interest rate, and repayment schedule are subject to the bank's credit assessment, vehicle age, and financing policy.</div>
                </div>
            </article>
        </section>

        <section class="card" style="margin-top: 18px;">
            <div class="card-body">
                <span class="section-kicker">Reference Cases</span>
                <h2 class="section-title">Illustrative Scenarios</h2>
                <div class="scenario-grid">
                    <?php foreach ($scenarioCards as $scenario): ?>
                        <div class="scenario-card">
                            <span><?php echo htmlspecialchars($scenario['label'], ENT_QUOTES, 'UTF-8'); ?></span>
                            <strong><?php echo htmlspecialchars(formatMoney((float) $scenario['value']), ENT_QUOTES, 'UTF-8'); ?></strong>
                            <small><?php echo htmlspecialchars($scenario['meta'], ENT_QUOTES, 'UTF-8'); ?></small>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
    </main>
</body>
</html>