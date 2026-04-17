<?php

// 1. Abstract Class
abstract class Notification {
    protected string $recipient;

    public function __construct(string $recipient) {
        $this->recipient = $recipient;
    }

    // Final method（不能被子类改）
    final public function logNotification() {
        $time = date("Y-m-d H:i:s");
        echo "[LOG] Notification sent at {$time}<br>";
    }

    // 抽象方法（必须实现）
    abstract public function send($message);
}


// 2. Email Notification
class EmailNotification extends Notification {
    public function send($message) {
        echo "Sending Email to {$this->recipient}: {$message}<br>";
        $this->logNotification();
    }
}

// 3. SMS Notification
class SmsNotification extends Notification {
    public function send($message) {
        echo "Sending SMS to {$this->recipient}: {$message}<br>";
        $this->logNotification();
    }
}

// 4. WhatsApp（扩展）
class WhatsAppNotification extends Notification {
    public function send($message) {
        echo "Sending WhatsApp to {$this->recipient}: {$message}<br>";
        $this->logNotification();
    }
}


// 5. Order Service
class OrderService {

    public function placeOrder(array $notifications) {
        echo "Order placed successfully!<br>";

        foreach ($notifications as $notification) {
            $notification->send("Your order is confirmed!");
        }
    }
}


// =====================
// 🧪 Test Code
// =====================
echo "<br>=== Notification System ===<br>";

$orderService = new OrderService();

$notifications = [
    new EmailNotification("user@example.com"),
    new SmsNotification("0123456789"),
    new WhatsAppNotification("0123456789")
];

$orderService->placeOrder($notifications);

?>