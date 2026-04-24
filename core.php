<?php



$telegram_api_token ='';
$telegram_user_chat_id ='';
//load telegram settings

$sql = "SELECT * FROM telegram WHERE status ='active'";
$result = $conn->query($sql);
if ($result->num_rows == 1) {
    $row = $result->fetch_assoc();
    $telegram_api_token = $row["api_token"];
    $telegram_user_chat_id = $row["chat_id"];
} else {
    logEvent("Admin", "Denied", "Could not load Telegram  settings: " . $conn->error, "Telegram");
}


function LogEvent($user, $status, $reason, $type)
{
    global $conn;
    $sql = "INSERT INTO system_logs (user, status, reason, type) VALUES ('$user', '$status', '$reason', '$type')";
    if ($conn->query($sql) == TRUE) {
        return true;
    } else {
        return false;
    }
}




function notify($msg)
{
    global $telegram_api_token;
    global $telegram_user_chat_id;

    $token = $telegram_api_token;
    $data = [
        "text" => $msg,
        "chat_id" => $telegram_user_chat_id
    ];
    $data_str = "https://api.telegram.org/bot" . $token . "/sendMessage?" . http_build_query($data);
    file_get_contents($data_str);
}




$user_agent = $_SERVER['HTTP_USER_AGENT'];

function getDevice()
{

    global $user_agent;

    $os_platform    =   "Unknown OS Platform";

    $os_array       =   array(
        '/windows nt 11/i'     =>  'Windows 11',
        '/windows nt 10/i'     =>  'Windows 10',
        '/windows nt 6.3/i'     =>  'Windows 8.1',
        '/windows nt 6.2/i'     =>  'Windows 8',
        '/windows nt 6.1/i'     =>  'Windows 7',
        '/windows nt 6.0/i'     =>  'Windows Vista',
        '/windows nt 5.2/i'     =>  'Windows Server 2003/XP x64',
        '/windows nt 5.1/i'     =>  'Windows XP',
        '/windows xp/i'         =>  'Windows XP',
        '/windows nt 5.0/i'     =>  'Windows 2000',
        '/windows me/i'         =>  'Windows ME',
        '/win98/i'              =>  'Windows 98',
        '/win95/i'              =>  'Windows 95',
        '/win16/i'              =>  'Windows 3.11',
        '/macintosh|mac os x/i' =>  'Mac OS X',
        '/mac_powerpc/i'        =>  'Mac OS 9',
        '/linux/i'              =>  'Linux',
        '/ubuntu/i'             =>  'Ubuntu',
        '/iphone/i'             =>  'iPhone',
        '/ipod/i'               =>  'iPod',
        '/ipad/i'               =>  'iPad',
        '/android/i'            =>  'Android',
        '/blackberry/i'         =>  'BlackBerry',
        '/webos/i'              =>  'Mobile'
    );

    foreach ($os_array as $regex => $value) {

        if (preg_match($regex, $user_agent)) {
            $os_platform    =   $value;
        }
    }

    return $os_platform;
}





function getBrowser()
{

    global $user_agent;

    $browser        =   "Unknown Browser";

    $browser_array  =   array(
        '/msie/i'       =>  'Internet Explorer',
        '/firefox/i'    =>  'Firefox',
        '/safari/i'     =>  'Safari',
        '/chrome/i'     =>  'Chrome',
        '/edge/i'       =>  'Edge',
        '/opera/i'      =>  'Opera',
        '/netscape/i'   =>  'Netscape',
        '/maxthon/i'    =>  'Maxthon',
        '/konqueror/i'  =>  'Konqueror',
        '/mobile/i'     =>  'Handheld Browser'
    );

    foreach ($browser_array as $regex => $value) {

        if (preg_match($regex, $user_agent)) {
            $browser    =   $value;
        }
    }

    return $browser;
}
