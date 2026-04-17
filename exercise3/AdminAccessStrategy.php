<?php
// 用户类
class User {
    public ?string $role;

    public function __construct(?string $role) {
        $this->role = $role;
    }
}


// 接口
interface AccessStrategy {
    public function canAccess(?User $user): bool;
}


// Admin only
class AdminOnlyStrategy implements AccessStrategy {
    public function canAccess(?User $user): bool {
        return $user !== null && $user->role === 'Admin';
    }
}


// Member（包括Admin）
class MemberOnlyStrategy implements AccessStrategy {
    public function canAccess(?User $user): bool {
        return $user !== null;
    }
}


// Guest（全部允许）
class GuestStrategy implements AccessStrategy {
    public function canAccess(?User $user): bool {
        return true;
    }
}


// Page Controller 模拟
class PageController {

    private AccessStrategy $strategy;

    public function __construct(AccessStrategy $strategy) {
        $this->strategy = $strategy;
    }

    public function handle(?User $user) {
        if ($this->strategy->canAccess($user)) {
            echo "Access Granted<br>";
        } else {
            echo "Access Denied - Redirect<br>";
        }
    }
}


// 测试
$admin = new User("Admin");
$member = new User("Member");
$guest = null;


// Admin 页面
$controller = new PageController(new AdminOnlyStrategy());
$controller->handle($admin);   // 允许
$controller->handle($member);  // 拒绝


// Member 页面
$controller = new PageController(new MemberOnlyStrategy());
$controller->handle($member);  // 允许
$controller->handle($guest);   // 拒绝


// Guest 页面
$controller = new PageController(new GuestStrategy());
$controller->handle($guest);   // 允许

?>