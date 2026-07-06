<?php

if (!function_exists('include_file')) {
    function include_file($file)
    {
        include(ROOTPATH . '/includes/' . $file);
    }
}

if (!function_exists('include_admin_file')) {
    function include_admin_file($file,$variables=[])
    {
        extract($variables);
        include(VIEWS_PATH . '/admin/includes/' . $file . '.php');
    }
}
if (!function_exists("includeFileWithVariables")) {
    function includeFileWithVariables($fileName, $variables)
    {
        extract($variables);
        include($fileName);
    }
}

if (!function_exists('include_home_file')) {
    function include_home_file($file)
    {
        include(VIEWS_PATH . '/home/includes/' . $file . '.php');
    }
}

if (!function_exists('assets')) {
    function assets($path, $default = ''): string
    {
        if (!is_file_exists($path) and !empty($default))
            return BASEPATH . DS . $default;;
        return BASEPATH . '/' . $path;
    }
}


if (!function_exists('is_file_exists')) {
    function is_file_exists($path): bool
    {
        return (!empty($path) and file_exists(ROOTPATH . DS . $path));
    }
}

if (!function_exists("load_model")) {
    function load_model($class_name)
    {
        $path_to_file = $_SERVER['DOCUMENT_ROOT'] . BASEPATH . '/models/' . $class_name . '.php';
//        $path_to_file =__DIR__. '/../models/' . $class_name . '.php';
        if (file_exists($path_to_file)) {
            require $path_to_file;
        }
    }
}

if (!function_exists('View')) {
    function View($url, $base_folder = '', $allowAnonymous = false): string
    {
        if (!empty($base_folder)) $base_folder .= '/';
        if (!str_contains($url, 'account')) {
            if (!isLogin(trim($base_folder,'/')) and !$allowAnonymous) {
                header("location: " . $base_folder.'login');
                die();
            }
        }
        return ROOTPATH . '/views/' . $base_folder . $url . '.php';
    }
}
if (!function_exists("__")) {
    function __($key)
    {
        global $lang;

        if (!isset($lang[$key])) return $key;
        else return $lang[$key];
    }
}


if (!function_exists('uploadfile')) {
    function uploadfile($input_name, $dest)
    {
        if (!isset($_FILES[$input_name]) or empty($_FILES[$input_name]['name'])) return null;
        $origin = strtolower(basename($_FILES[$input_name]['name']));
        $fulldest = $dest . $origin;
        $filename = $origin;
        for ($i = 1; file_exists($fulldest); $i++) {
            $fileext = (strpos($origin, '.') === false ? '' : '.' . substr(strrchr($origin, "."), 1));
            $filename = substr($origin, 0, strlen($origin) - strlen($fileext)) . '[' . $i . ']' . $fileext;
            $fulldest = $dest . $filename;
        }

        if (move_uploaded_file($_FILES[$input_name]["tmp_name"], ROOTPATH . DS . $fulldest))
            return $fulldest;
        return false;
    }

}


if (!function_exists('old')) {
    function old($name, $default = "")
    {
        return ($_SESSION['old'][$name] ?? $default);
    }
}


if (!function_exists('old_file')) {
    function old_file($name, $default = "")
    {
        return (isset($_SESSION['old_file'][$name]) ? $_SESSION['old_file'][$name]['name'] : $default);
    }
}

if (!function_exists('has_error')) {
    function has_error()
    {
        return isset($_SESSION[Toaster::ERROR->name]);
    }
}

if (!function_exists('has_success')) {
    function has_success(): bool
    {
        return isset($_SESSION[Toaster::SUCCESS->name]);
    }
}

if (!function_exists('set_session')) {
    function set_session($key, $value = ''): void
    {
        $_SESSION[$key] = __($value);
    }
}

if (!function_exists('set_sessions')) {
    function set_sessions($key, $value = ''): void
    {
        $_SESSION[$key][] = __($value);
    }
}

if (!function_exists('has_session')) {
    function has_session($key): bool
    {
        return isset($_SESSION[$key]);
    }
}

if (!function_exists('get_session')) {
    function get_session($key, $default = ''): string
    {
        return isset($_SESSION[$key]) ? $_SESSION[$key] : $default;
    }
}

if (!function_exists('isLogin')) {
    function isLogin($value = 'admin'): bool
    {
        return (isset($_SESSION['login']) and  $_SESSION['login']==$value);
    }
}

if (!function_exists('clear_sessions')) {
    function clear_sessions($keys = []): void
    {
        foreach ($keys as $key) {
            unset($_SESSION[$key]);
        }
    }
}


if (!function_exists('set_permissions')) {
    function set_permissions($items): void
    {
        $_SESSION['permissions'] = $items;
    }
}

if (!function_exists('get_permissions')) {
    function get_permissions(): array
    {
        return $_SESSION['permissions'];
    }
}

if (!function_exists('success')) {
    function success(): string
    {
        return $_SESSION[Toaster::SUCCESS->name];
    }
}


if (!function_exists('clear_success')) {
    function clear_success()
    {
        unset($_SESSION[Toaster::SUCCESS->name]);
        clear_old();
    }
}

if (!function_exists('errors')) {
    function errors()
    {
        return $_SESSION[Toaster::ERROR->name];
    }
}
if (!function_exists('error')) {
    function error($name)
    {
        return (isset($_SESSION[Toaster::ERROR->name][$name]) ? $_SESSION[Toaster::ERROR->name][$name] : "");
    }
}

if (!function_exists('clear_error')) {
    function clear_error()
    {
        unset($_SESSION[Toaster::ERROR->name]);
    }
}

if (!function_exists('clear_old')) {
    function clear_old()
    {
        unset($_SESSION['old']);
        unset($_SESSION['old_file']);
    }
}

if (!function_exists('redirect')) {
    function redirect($url)
    {
        header("location: " . $url);
//        echo("<script>location.href = '".$page."';</script>");
    }
}












