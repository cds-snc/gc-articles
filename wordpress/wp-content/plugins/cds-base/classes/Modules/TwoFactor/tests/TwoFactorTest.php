<?php

use CDS\Modules\TwoFactor\TwoFactor;

if (!class_exists('WP_User')) {
    class WP_User
    {
        public function __construct(public int $ID = 0)
        {
        }

        public function exists(): bool
        {
            return $this->ID > 0;
        }
    }
}

if (!class_exists('WP_Error')) {
    class WP_Error
    {
        public function __construct(public $code = '', public $message = '', public $data = '')
        {
        }

        public function get_error_code()
        {
            return $this->code;
        }
    }
}

if (!class_exists('Two_Factor_Core_Alias')) {
    class Two_Factor_Core_Alias
    {
        public const REST_NAMESPACE = 'two-factor/1.0';
        public static array $enrolled = [];
        public static bool $apiRequest = false;

        public static function is_user_using_two_factor($userId): bool
        {
            return in_array($userId, self::$enrolled, true);
        }

        public static function is_api_request(): bool
        {
            return self::$apiRequest;
        }
    }
}

class TwoFactorTestJsonError extends Exception
{
}

if (!function_exists('__')) {
    function __($text, $domain = 'default')
    {
        return $text;
    }
}

if (!function_exists('wp_get_current_user')) {
    function wp_get_current_user()
    {
        return $GLOBALS['two_factor_test_current_user'];
    }
}

if (!function_exists('wp_doing_cron')) {
    function wp_doing_cron()
    {
        return false;
    }
}

if (!function_exists('wp_doing_ajax')) {
    function wp_doing_ajax()
    {
        return $GLOBALS['two_factor_test_doing_ajax'] ?? false;
    }
}

if (!function_exists('wp_unslash')) {
    function wp_unslash($value)
    {
        return $value;
    }
}

if (!function_exists('sanitize_key')) {
    function sanitize_key($key)
    {
        return preg_replace('/[^a-z0-9_\-]/', '', strtolower($key));
    }
}

if (!function_exists('wp_send_json_error')) {
    function wp_send_json_error($data = null, $status = null)
    {
        throw new TwoFactorTestJsonError((string) $status);
    }
}

function twoFactorTestRequest(string $route): object
{
    return new class ($route) {
        public function __construct(private string $route)
        {
        }

        public function get_route(): string
        {
            return $this->route;
        }
    };
}

beforeEach(function () {
    Two_Factor_Core_Alias::$enrolled = [];
    Two_Factor_Core_Alias::$apiRequest = false;
    $GLOBALS['two_factor_test_current_user'] = new WP_User(5);
    $GLOBALS['two_factor_test_doing_ajax'] = false;
    unset($_REQUEST['action']);
    $this->twoFactor = (new ReflectionClass(TwoFactor::class))->newInstanceWithoutConstructor();
});

test('REST requests from users without 2FA are rejected', function () {
    $result = $this->twoFactor->restrictRestWithout2FA(null, null, twoFactorTestRequest('/wp/v2/posts'));

    expect($result)->toBeInstanceOf(WP_Error::class);
    expect($result->get_error_code())->toBe('two_factor_required');
    expect($result->data)->toBe(['status' => 403]);
});

test('REST two-factor enrollment endpoints remain available to users without 2FA', function () {
    expect($this->twoFactor->restrictRestWithout2FA(null, null, twoFactorTestRequest('/two-factor/1.0/totp')))->toBeNull();
});

test('REST requests from enrolled or anonymous users are not affected', function () {
    Two_Factor_Core_Alias::$enrolled = [5];
    expect($this->twoFactor->restrictRestWithout2FA(null, null, twoFactorTestRequest('/wp/v2/posts')))->toBeNull();

    $GLOBALS['two_factor_test_current_user'] = new WP_User(0);
    expect($this->twoFactor->restrictRestWithout2FA(null, null, twoFactorTestRequest('/wp/v2/posts')))->toBeNull();
});

test('API logins (e.g. JWT token issuance) are blocked for users without 2FA', function () {
    $user = new WP_User(5);

    expect($this->twoFactor->blockApiLoginWithout2FA($user))->toBe($user);

    Two_Factor_Core_Alias::$apiRequest = true;
    expect($this->twoFactor->blockApiLoginWithout2FA($user))->toBeInstanceOf(WP_Error::class);

    Two_Factor_Core_Alias::$enrolled = [5];
    expect($this->twoFactor->blockApiLoginWithout2FA($user))->toBe($user);
});

test('admin-ajax is blocked for users without 2FA except allowlisted actions', function () {
    $GLOBALS['two_factor_test_doing_ajax'] = true;

    $_REQUEST['action'] = 'heartbeat';
    $this->twoFactor->enforce2FA();

    $_REQUEST['action'] = 'inline-save';
    expect(fn () => $this->twoFactor->enforce2FA())->toThrow(TwoFactorTestJsonError::class, '403');

    Two_Factor_Core_Alias::$enrolled = [5];
    $this->twoFactor->enforce2FA();
});
