<?php

use App\Models\User;
use App\Models\Client;
use App\Models\Country;
use Modules\Point\Models\Point;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;
use App\Settings\GeneralSettings;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;
use App\Settings\ApplicationSettings;
use App\Settings\GlobalizationSettings;
use App\Settings\SiteSettings;
// use Modules\Point\Settings\PointSettings;

function authUser(): User | Client | null
{
    if (auth()->user()) {
        return auth()->user();
    }

    return auth('client')->user();
}

function checkPoint($key)
{
    if (!class_exists('laratrist\Royalty\Models\Point')) {
        return false;
    }

    $exists = Modules\Point\Models\Point::where('key', $key)->first();

    if ($exists) {
        return true;
    }
    return false;
}


function getTimezone()
{
    $url = 'http://ip-api.com/json/' . request()->ip();
    $tz = file_get_contents($url);
    return json_decode($tz, true)['timezone'];
}

// Function to get the client IP address
function get_client_ip()
{
    $ipaddress = '';
    if (isset($_SERVER['HTTP_CLIENT_IP']))
        $ipaddress = $_SERVER['HTTP_CLIENT_IP'];
    else if (isset($_SERVER['HTTP_X_FORWARDED_FOR']))
        $ipaddress = $_SERVER['HTTP_X_FORWARDED_FOR'];
    else if (isset($_SERVER['HTTP_X_FORWARDED']))
        $ipaddress = $_SERVER['HTTP_X_FORWARDED'];
    else if (isset($_SERVER['HTTP_FORWARDED_FOR']))
        $ipaddress = $_SERVER['HTTP_FORWARDED_FOR'];
    else if (isset($_SERVER['HTTP_FORWARDED']))
        $ipaddress = $_SERVER['HTTP_FORWARDED'];
    else if (isset($_SERVER['REMOTE_ADDR']))
        $ipaddress = $_SERVER['REMOTE_ADDR'];
    else
        $ipaddress = 'UNKNOWN';
    return $ipaddress;
}

function is_image($extension)
{
    return in_array($extension, ['jpg', 'jpeg', 'png', 'gif', 'bmp', 'webp', 'svg', 'tiff']);
}

function is_path_image($url)
{
    $mimeType = getMimeTypeFromUrl($url);

    return str_starts_with($mimeType, 'image/');
}

function getMimeTypeFromUrl($url)
{
    $headers = get_headers($url, 1);

    if (isset($headers['Content-Type'])) {
        return is_array($headers['Content-Type']) ? $headers['Content-Type'][0] : $headers['Content-Type'];
    }

    return null;
}

function file_name_from_path($url)
{
    return pathinfo(parse_url($url, PHP_URL_PATH), PATHINFO_BASENAME);
}

/**
 * Auth user.
 */
function user(): ?User
{
    return auth()->user();
}

function flagImage($iso2)
{
    return "https://flagpedia.net/data/flags/h120/" . str($iso2)->lower() . ".webp";
}

/**
 * Auth user.
 */
function client(): ?Client
{
    if (auth()->user()) {
        return auth()->user();
    }

    return auth('client')->user();
}

// In your helper file or any appropriate file where you keep helper functions
function maskCreditCard($creditCardNumber)
{
    // Replace all characters except the last four with X
    $masked = str_repeat('X', 12) . substr($creditCardNumber, -4);

    // Format the masked string as XXXX-XXXX-XXXX-1456
    $formatted = implode('-', str_split($masked, 4));

    return $formatted;
}

function toggleMode(Request $request): bool
{
    if ($request->session()->has('dark_mode_enabled_flag')) {
        $request->session()->forget(['dark_mode_enabled_flag']);
    } else {
        $request->session()->put('dark_mode_enabled_flag', 'dark_mode_enabled_flag');
    }

    return $request->session()->has('dark_mode_enabled_flag');
}

if (!function_exists('request')) {

    function request(): \Illuminate\Http\Request
    {
        return request();
    }
}

function changeFromSARToUSD($sar_val)
{
    try {
        return round($sar_val / Cache::get('usd_val', 3.75), 2);
    } catch (\Throwable $th) {
        Log::error('General@changeFromSARToUSD ' . $th->getMessage());
    }
}

function safeToCalculate($number)
{
    return floatval(str_replace(',', '.', $number));
}

function pathContains($word)
{
    return str_contains(app(\Illuminate\Http\Request::class)->path(), $word);
}
function checkPath($word)
{
    return app(\Illuminate\Http\Request::class)->path() == $word;
}


function carbonDays($index)
{
    $days = [
        'Saturday' => \Carbon\Carbon::SATURDAY,
        'Sunday' => \Carbon\Carbon::SUNDAY,
        'Monday' => \Carbon\Carbon::MONDAY,
        'Tuesday' => \Carbon\Carbon::TUESDAY,
        'Wednesday' => \Carbon\Carbon::WEDNESDAY,
        'Thursday' => \Carbon\Carbon::THURSDAY,
        'Friday' => \Carbon\Carbon::FRIDAY,
    ];

    return $days[$index];
}

function days($index)
{
    $days = [
        '1' => 'Saturday',
        '2' => 'Sunday',
        '3' => 'Monday',
        '4' => 'Tuesday',
        '5' => 'Wednesday',
        '6' => 'Thursday',
        '7' => 'Friday',
    ];

    return __($days[$index]);
}
function ex_days($index)
{
    $days = [
        'Saturday' => '1',
        'Sunday' => '2',
        'Monday' => '3',
        'Tuesday' => '4',
        'Wednesday' => '5',
        'Thursday' => '6',
        'Friday' => '7',
    ];

    return $days[$index];
}



function arabicFaker()
{
    return Faker\Factory::create('ar_SA');
}

function englishFaker()
{
    return Faker\Factory::create('en_US');
}

function generalSettings(): ?GeneralSettings
{
    return Cache::rememberForever('general-settings', function () {
        return once(fn() => app(GeneralSettings::class));
    });
}

function globalizationSettings(): ?GlobalizationSettings
{
    return Cache::rememberForever('globalization-settings', function () {
        return once(fn() => app(GlobalizationSettings::class));
    });
}

function countriesIso2()
{
    $countries = globalizationSettings()->countries;

    if (count($countries) <= 0) {
        return ['sa'];
    }

    $iso2s = [];

    foreach (json_decode(Country::find($countries)->pluck('payload')) as $value) {
        $iso2s[] = str(json_decode($value)->iso2)->lower();
    }

    return $iso2s;
}

function applicationSettings(): ?ApplicationSettings
{
    return Cache::rememberForever('application-settings', function () {
        return once(fn() => app(ApplicationSettings::class));
    });
}

function siteSettings(): ?SiteSettings
{
    return Cache::rememberForever('site-settings', function () {
        return once(fn() => app(SiteSettings::class));
    });
}

function getDummyHtml()
{
    return '
        <div class="product-container">
            <h1 class="product-title">Product Name</h1>
            <img src="product-image.jpg" alt="Product Image" class="product-image">
            <div class="product-price">$99.99</div>
            <div class="product-description">
                This is a brief description of the product. It provides an overview of the main features and benefits of the product.
            </div>
            <ul class="product-features">
                <li>Feature 1</li>
                <li>Feature 2</li>
                <li>Feature 3</li>
                <li>Feature 4</li>
            </ul>
            <a href="#" class="buy-now-button">Buy Now</a>
        </div>
    ';
}

function page($page)
{
    return once(function () use ($page) {
        return \App\Models\Page::find($page);
    });
}


function formatPrice($price)
{
    // Check if the price has no decimal part or only '.00'
    if (floor($price) == $price) {
        return (string)(int)$price; // Return as an integer if it's a whole number
    }

    // Return as a float if it has a decimal value
    return number_format($price, 2);
}

function to_fixed($number)
{
    $number = truncatedNumber($number);

    if (floor($number) == $number) {
        return number_format((float) $number, 0, '.', ',');
    }

    return number_format((float) floor($number * 100) / 100, 2, '.', ',');
}

function notifiyAllUsers($notificationInstanace)
{
    User::all()->each(function (User $user) use ($notificationInstanace) {
        $user->notify($notificationInstanace);
    });
}

function notificationRoute($notificationInstanace)
{
    try {
        if ($notificationInstanace->type == \App\Notifications\NewContactUs::class) {
            return route('contacts.index');
        }

        if ($notificationInstanace->type == \App\Notifications\InformUserForProccessedFile::class) {
            return '#';
        }

        if ($notificationInstanace->type == \App\Notifications\NewBooking::class) {
            return route('bookings.show', $notificationInstanace->data['id']);
        }
    } catch (\Throwable $th) {
        Log::error('General@notificationRoute ' . $th->getMessage());

        return false;
    }
}

function requiredIfEnglishEnabled()
{
    return Rule::requiredIf(function () {
        return (bool) app(GeneralSettings::class)->is_english_active;
    });
}

function faTOen($string)
{
    return strtr($string, ['۰' => '0', '۱' => '1', '۲' => '2', '۳' => '3', '۴' => '4', '۵' => '5', '۶' => '6', '۷' => '7', '۸' => '8', '۹' => '9', '٠' => '0', '١' => '1', '٢' => '2', '٣' => '3', '٤' => '4', '٥' => '5', '٦' => '6', '٧' => '7', '٨' => '8', '٩' => '9']);
}

function generateNumberWithHash($number)
{
    return '#' . str_pad($number, 6, '0', STR_PAD_LEFT);
}

function generateNumberWithOutHash($number)
{
    return str_pad($number, 6, '0', STR_PAD_LEFT);
}

function generateSku($number)
{
    return 'SKU' . str_replace('#', '', generateNumberWithHash($number));
}

function generateNumberWithFiveForClientDigitsHash($number)
{
    return '#' . str_pad($number, 5, '0', STR_PAD_LEFT);
}

function generateNumberTwoDigits($number)
{
    return '#' . str_pad($number, 2, '0', STR_PAD_LEFT);
}

/**
 * @return int
 */
if (!function_exists('isSafari')) {
    function isSafari(): int
    {
        //Check Browser:

        $u_agent = $_SERVER['HTTP_USER_AGENT'];
        $bname = 'Unknown';

        // Next get the name of the useragent yes seperately and for good reason
        if (preg_match('/MSIE/i', $u_agent) && !preg_match('/Opera/i', $u_agent)) {
            $bname = 'Internet Explorer';
        } elseif (preg_match('/Edg/i', $u_agent)) {
            $bname = 'Microsoft Edg';
        } elseif (preg_match('/Firefox/i', $u_agent)) {
            $bname = 'Mozilla Firefox';
        } elseif (preg_match('/OPR/i', $u_agent)) {
            $bname = 'Opera';
        } elseif (preg_match('/Chrome/i', $u_agent)) {
            $bname = 'Google Chrome';
        } elseif (preg_match('/Safari/i', $u_agent)) {
            $bname = 'Apple Safari';
        } elseif (preg_match('/Netscape/i', $u_agent)) {
            $bname = 'Netscape';
        }

        return $bname == 'Apple Safari' ? 1 : 0;
    }
}

if (!function_exists('result')) {
    function result($status, $message, $status_code)
    {
        $arr = ['status' => $status, 'message' => $message, 'status_code' => $status_code];

        return $arr;
    }
}

function count_digit($number)
{
    return strlen((string) $number);
}

function generateRandomNumber($length = 8)
{
    $random = '';
    srand((float) microtime() * 1000000);

    $data = '123456123456789071234567890890';

    for ($i = 0; $i < $length; $i++) {
        $random .= substr($data, (rand() % (strlen($data))), 1);
    }

    return $random;
}

function fcmWithAps($notification, $unread_count = null, $tokens = [], $model = null, $model_id = null)
{
    $data = [
        'title' => $notification['title'],
        'body' => $notification['body'],
        'sound' => 'default',
    ];

    $data['sound'] = 'default';

    if ($model) {
        $data['model'] = $model;
    }

    if ($model_id) {
        $data['id'] = $model_id;
    }

    if ($unread_count) {
        $data['badge'] = $unread_count;
    }

    $url = 'https://fcm.googleapis.com/fcm/send';

    $headers = [
        'Authorization' => config('app.keys.GOOGLE_NOTIFICATION_KEY'),
        'Content-Type: application/json',
    ];

    $notifications = [
        'title' => $notification['title'],
        'body' => $notification['body'],
        'sound' => 'default',
    ];

    if ($model) {
        $notifications['model'] = $model;
    }

    if ($model_id) {
        $notifications['id'] = $model_id;
    }

    if ($unread_count) {
        $notifications['badge'] = $unread_count;
    }

    $body = [
        'registration_ids' => $tokens,
        'priority' => 'high',
        'notification' => $notifications,
        'data' => $data,
    ];

    $response = Http::withHeaders($headers)->post($url, $body)->body();

    Log::info($response);

    return $response;
}

function convert($string)
{
    $persian = ['۰', '۱', '۲', '۳', '۴', '۵', '۶', '۷', '۸', '۹'];
    $arabic = ['٠', '١', '٢', '٣', '٤', '٥', '٦', '٧', '٨', '٩'];

    $num = range(0, 9);
    $convertedPersianNums = str_replace($persian, $num, $string);
    $englishNumbersOnly = str_replace($arabic, $num, $convertedPersianNums);

    return $englishNumbersOnly;
}

function fcmWithApsWithOutUnreadCountUsingTopic($notification, $topic, $model = null, $model_id = null)
{

    $data = [
        'title' => $notification['title'],
        'body' => $notification['body'],
        'sound' => 'default',
    ];

    $data['sound'] = 'default';

    $url = 'https://fcm.googleapis.com/fcm/send';

    $headers = [
        'Authorization' => config('app.keys.GOOGLE_NOTIFICATION_KEY'),
        'Content-Type: application/json',
    ];

    $notifications = [
        'title' => $notification['title'],
        'body' => $notification['body'],
        'sound' => 'default',
    ];

    if ($model) {
        $data['model'] = $model;
    }

    if ($model_id) {
        $data['id'] = $model_id;
    }

    if ($model) {
        $notifications['model'] = $model;
    }

    if ($model_id) {
        $notifications['id'] = $model_id;
    }

    if (config('app.env') != 'production') {
        $topic = $topic . '_test';
    }

    $body = [
        'to' => '/topics/' . $topic,
        'priority' => 'high',
        'notification' => $notifications,
        'data' => $data,
    ];
    $response = Http::withHeaders($headers)->post($url, $body)->body();

    Log::info($response);

    return $response;
}

// function sdcLink()
// {
//     if (!(bool) settings('sdc')) {
//         return null;
//     }

//     if (!client()) {
//         return '';
//     }

//     $phone = client()->phone_number;

//     $signature = bcrypt('vlloplswlcueSfjf0RAoBvWLjumYByw5I_0' . $phone);
//     $local = App::getLocale();

//     return "https://web.sdcappsa.com/?app=52&phone=0{$phone}&language={$local}&signature={$signature}";
// }

function random_color()
{
    return '#' . substr(md5(rand()), 0, 6);
}

function randomArrayColors($count)
{
    $colors = [
        '#e59d4d',
        '#89c5f1',
        '#eff1f5',
        '#995fd1',
        '#da5a47',
    ];

    if ($count <= 5) {
        return $colors;
    }

    for ($i = 5; $i <= $count; $i++) {
        $colors[] = random_color();
    }

    return $colors;
}

function getClientWithTrashed(int $client_id)
{
    return \App\Models\Client::withTrashed()->find($client_id);
}

// function createShipping($subscription)
// {
//     $item = $subscription;

//     $customer = $subscription->client;

//     $recipient_mobile = optional($subscription->location)->phone_number ?? $customer->phone_number;

//     $recipient_name = $customer->name ?? $customer->number();

//     $item_desc = "{$subscription->membership->name} - {$subscription->package->name}";

//     $variables = [
//         'passKey' => 'IrI@2287',
//         'sentDate' => date('Y/m/d'),
//         'shipType' => 'DLV',
//         'sName' => config('app.name'),
//         'sContact' => config('app.name'),
//         'sAddr1' => 'Jeddah',
//         'sAddr2' => '',
//         'sCity' => 'Jeddah',
//         'sPhone' => '0' . settings('phone_number_of_ittihad'),
//         'sCntry' => 'SA',
//     ];

//     $parameters = [
//         'refNo' => "ITT{$subscription->id}{$subscription->client->id}{$subscription->client->client_random_id}" . generateRandomNumber(),
//         'idNo' => 'id',
//         'cName' => $recipient_name,
//         'cntry' => 'KSA',
//         'cCity' => getCityNameByShippingMethod(optional($subscription->location)->city_id),
//         'cMobile' => '0' . $recipient_mobile,
//         'cAddr1' => optional($subscription->location)->address ?? getCityNameByShippingMethod(optional($subscription->location)->city_id),
//         'cAddr2' => '',
//         'PCs' => 1, //every 5 pieces in box
//         'cEmail' => $item->client->email ?? '',
//         'weight' => 0.1,
//         'cZip' => '',
//         'cPOBox' => '',
//         'cTel1' => '',
//         'cTel2' => '',
//         'carrValue' => '',
//         'carrCurr' => '',
//         'codAmt' => '',
//         'custVal' => 0,
//         'custCurr' => '',
//         'insrAmt' => '',
//         'insrCurr' => '',
//         'itemDesc' => $item_desc,
//         'prefDelvDate' => '',
//         'gpsPoints' => '',
//     ];

//     $xml = createXml('addShip', array_merge($parameters, $variables));

//     $result = send($xml);

//     if (isset($result->Body->addShipResponse)) {
//         $response = (array) $result->Body->addShipResponse->addShipResult;
//     } else {
//         $response = (array) $result->Body->Fault->faultstring;
//     }

//     if (is_numeric($response[0])) {
//         return json_encode(['status' => true, 'value' => $response[0]]);
//     }

//     return json_encode(['status' => false, 'value' => $response[0]]);
// }

// function getCityNameByShippingMethod($id = 0)
// {
//     Log::info($id);

//     return \App\Models\City::find($id)->smsa_name;
// }

function createXml($method, $variables)
{
    $xmlcontent = '<?xml version="1.0" encoding="utf-8"?>
      <soap:Envelope xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance" xmlns:xsd="http://www.w3.org/2001/XMLSchema" xmlns:soap="http://schemas.xmlsoap.org/soap/envelope/">
        <soap:Body>
          <' . $method . ' xmlns="http://track.smsaexpress.com/secom/">';
    if (count($variables)) {
        foreach ($variables as $key => $val) {
            $xmlcontent .= '<' . $key . '>' . $val . '</' . $key . '>';
        }
    }
    $xmlcontent .= '</' . $method . '>
        </soap:Body>
      </soap:Envelope>';
    $headers = [
        'POST /SECOM/SMSAwebService.asmx HTTP/1.1',
        'Host: track.smsaexpress.com',
        'Content-Type: text/xml; charset=utf-8',
        'Content-Length: ' . strlen($xmlcontent),
        'SOAPAction: http://track.smsaexpress.com/secom/' . $method,
    ];

    return [
        'xml' => $xmlcontent,
        'header' => $headers,
    ];
}

function getPdf($subscription)
{
    if ($subscription->pdf()) {
        return;
    }

    $variables = [
        'passKey' => 'IrI@2287',
        'awbNo' => $subscription->tracking_number,
    ];

    $xml = createXml('getPDF', $variables);
    $result = send($xml);
    $response = (array) $result->Body->getPDFResponse->getPDFResult;

    config('database.default', 'membership_db');

    try {
        $subscription
            ->setConnection('membership_db')
            ->addMediaFromBase64($response[0])
            ->usingFileName('policy.pdf')
            ->toMediaCollection('pdf');
    } catch (\Throwable $th) {
        Log::error('General@getPdf ' . $th->getMessage());
        Log::info(json_encode($result));
    }
}

function send(array $data)
{
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_HTTPHEADER, $data['header']);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
    curl_setopt($ch, CURLOPT_URL, 'http://track.smsaexpress.com/SECOM/SMSAwebService.asmx');
    curl_setopt($ch, CURLOPT_POST, 1);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $data['xml']);
    $content = curl_exec($ch);

    $clean_xml = str_ireplace(['SOAP-ENV:', 'SOAP:'], '', $content);
    $xml = simplexml_load_string($clean_xml);

    return $xml;
}

function locationType($type)
{
    if ($type == 'ًWork' || $type == __('Work', [], 'ar')) {
        return $type;
    }

    if ($type == 'Home' || $type == __('Home', [], 'ar')) {
        return $type;
    } else {
        return 'Others';
    }
}

function number_format_short($n, $precision = 1)
{
    if ($n <= 9999) {
        // 0 - 9999
        $n_format = number_format($n, $precision);
        $suffix = '';
    } elseif ($n <= 999999) {
        // 0.9k-850k
        $n_format = (int) ($n / 1000);
        $suffix = 'K';
    } elseif ($n <= 999999999) {
        // 0.9m-850m
        $n_format = number_format(($n / 1000000), $precision);
        $suffix = 'M';
    } elseif ($n <= 999999999999) {
        // 0.9b-850b
        $n_format = number_format(($n / 1000000000), $precision);
        $suffix = 'B';
    } else {
        // 0.9t+
        $n_format = number_format(($n / 1000000000000), $precision);
        $suffix = 'T';
    }

    // Remove unecessary zeroes after decimal. "1.0" -> "1"; "1.00" -> "1"
    // Intentionally does not affect partials, eg "1.50" -> "1.50"
    if ($precision > 0) {
        $dotzero = '.' . str_repeat('0', $precision);
        $n_format = str_replace($dotzero, '', $n_format);
    }

    return $n_format . $suffix;
}

function forgetCacheForSuggestions()
{
    Cache::forget('like_suggestions_' . client()->id);

    Cache::forget('dislike_suggestions_' . client()->id);
}

function forgetCacheForService()
{
    // Dispatch the job to run the Artisan command in the background
    // App\Jobs\RunAllServicesCacheCommand::dispatch();
}

function allUsersTopic(): string
{
    if (app()->isProduction()) {
        return 'all_users';
    }
    return 'all_users_test';
}


function transactiontypeText($type)
{
    return ($type == 'withdraw') ? __('Procurement discount') : __('Recharge balance');
}


function taxValue($total, $tax_on_merchant = false, $tax = 15)
{
    $taxRate = $tax / 100;

    if ($tax_on_merchant) {

        return truncatedNumber($total - ($total / (1 + $taxRate)));
    }

    return truncatedNumber($total * $taxRate);
}


function getChartHexaColor()
{
    if (session()->has('dark_mode_enabled_flag')) {
        return '#560dc4';
    }

    return '#560dc4';
}

function isDarkMode()
{
    return session()->has('dark_mode_enabled_flag');
}

function modeStatus()
{
    if (isDarkMode()) {
        return 'dark';
    }
    return 'light';
}

function truncatedNumber($number)
{
    return (float) floor($number * 100) / 100;
}

function notificationCount()
{
    return once(fn() => user()->notifications()->unread()->count());
}


function getNotifications($take = 15)
{
    return once(
        fn() =>
        user()->notifications()->unread()->take($take)->get()
    );
}

function getKsaCities()
{
    return Cache::remember('all_cities', Carbon::parse('1 hour'), function () {
        return \App\Models\City::where('country_id', Country::KSA)->orderBy('order')->get();
    });
}

function getSections()
{
    return Cache::rememberForever('all_sections', function () {
        return \App\Models\Section::active()->orderBy('order')->get();
    });
}

function getCountries()
{
    return Cache::rememberForever('active-countries', function () {
        return \App\Models\Country::whereIntegerInRaw('id', globalizationSettings()->countries)->get();
    });
}

function isImageOrVideoUrl($url)
{
    // Get the file extension from the URL
    $extension = strtolower(pathinfo(parse_url($url, PHP_URL_PATH), PATHINFO_EXTENSION));

    // Define allowed image and video extensions
    $imageExtensions = ['jpg', 'jpeg', 'png', 'gif', 'bmp', 'webp'];
    $videoExtensions = ['mp4', 'avi', 'mkv', 'mov', 'webm'];

    // Check if the extension matches any image or video extension
    if (in_array($extension, $imageExtensions)) {
        return 'image';
    } elseif (in_array($extension, $videoExtensions)) {
        return 'video';
    }

    // If the extension doesn't match any, return false
    return false;
}

function icons()
{
    return Cache::rememberForever(
        'icons',
        fn() =>
        once(
            fn() => collect(Illuminate\Support\Facades\File::files(public_path('/dashboard_assets/assets/images/svg-icon/SVG')))->map(function ($icon) {
                return [
                    'filename' => pathinfo($icon->getFilename(), PATHINFO_FILENAME),
                    'path' => '/dashboard_assets/assets/images/svg-icon/SVG/' . $icon->getFilename(),
                ];
            })
        )
    );
}

function convertColor($color)
{
    if (str($color)->contains('#')) {
        $color  = '#' . ltrim($color, '#');
    }

    // Check if the input is already a hex color (with or without alpha)
    if (preg_match('/^#([A-Fa-f0-9]{6}|[A-Fa-f0-9]{8})$/', $color)) {
        return $color; // Return the hex color as is
    }

    // If the color is in rgba format, convert it to hex
    if (preg_match('/rgba?\(\s*(\d+),\s*(\d+),\s*(\d+),\s*(\d*\.?\d+)\)/', $color, $matches)) {
        $red = intval($matches[1]);
        $green = intval($matches[2]);
        $blue = intval($matches[3]);
        $alpha = floatval($matches[4]);

        // Convert red, green, blue to hexadecimal
        $hexRed = str_pad(dechex($red), 2, '0', STR_PAD_LEFT);
        $hexGreen = str_pad(dechex($green), 2, '0', STR_PAD_LEFT);
        $hexBlue = str_pad(dechex($blue), 2, '0', STR_PAD_LEFT);

        // Convert alpha (0 to 1) to 2-digit hexadecimal
        $hexAlpha = str_pad(dechex((int) round($alpha * 255)), 2, '0', STR_PAD_LEFT);

        // Return the full hex string including alpha
        return "#{$hexRed}{$hexGreen}{$hexBlue}{$hexAlpha}";
    }

    // Return null or an error message if the input is neither valid hex nor rgba
    return '#FFF';
}

function getFileExtensionFromUrl($url)
{
    // Use pathinfo to extract the file extension
    $pathInfo = pathinfo(parse_url($url, PHP_URL_PATH));
    return isset($pathInfo['extension']) ? strtolower($pathInfo['extension']) : null;
}


function getFileNameFromUrl($url): string
{
    // Parse the URL and extract the path
    $path = parse_url($url, PHP_URL_PATH);

    // Get the file name from the path
    return pathinfo($path, PATHINFO_BASENAME);
}

function addPlusIfNeeded(string $number): string
{
    return substr($number, 0, 1) === '+' ? $number : '+' . $number;
}

function filterAllowedPaymentMethods(array $paymentMethods)
{
    $generalSettings = generalSettings();

    $allowedPaymentMethods = [];

    if ($generalSettings->is_active_moyasar) {
        $allowedPaymentMethods[] = 'moyasar';
    }

    if ($generalSettings->is_active_tabby) {
        $allowedPaymentMethods[] = 'tabby';
    }

    if ($generalSettings->is_active_tamara) {
        $allowedPaymentMethods[] = 'tamara';
    }

    if ($generalSettings->is_active_wallet) {
        $allowedPaymentMethods[] = 'wallet';
    }

    if ($generalSettings->is_active_bank_transfer) {
        $allowedPaymentMethods[] = 'bank_transfer';
    }

    if ($generalSettings->is_active_applepay) {
        $allowedPaymentMethods[] = 'moyasar_apple';
    }

    return array_filter($paymentMethods, function ($item) use ($allowedPaymentMethods) {
        return in_array($item, $allowedPaymentMethods);
    });
}

// if (!function_exists('checkPermission')) {
/**
 * Check if the user has a specific permission and handle failure.
 *
 * @param string $permission The permission to check.
 * @param string $event The event to dispatch if the permission check fails.
 * @param string $message The message to dispatch if the permission check fails.
 * @return bool Returns true if the user has the permission, false otherwise.
 */
function checkPermission($permission,  $message = 'Unauthorized action.')
{
    $user = auth()->user();

    if ($user->isSuperAdmin()) {
        return true;
    };

    if (!$user || !$user->can($permission)) {
        return false;
    }

    return true;
}
// }

// if (!function_exists('permissiondeniedMessage')) {
/**
 * Check if the user has a specific permission and handle failure.
 * @return string Returns true if the user has the permission, false otherwise.
 */
function permissiondeniedMessage($permission = null)
{
    if ($permission) {
        return __("You do not have the required permission to perform this action.") . ' : ' . $permission;
    }
    return __("You do not have the required permission to perform this action.");
}
// }

function inImageArray($extension)
{
    return in_array($extension, ['jpg', 'jpeg', 'png', 'gif', 'bmp', 'webp', 'svg', 'tiff']);
}


function fakeImage(\Illuminate\Database\Eloquent\Model $model, $topic = '')
{
    $model->addMediaFromString(Http::get("https://picsum.photos/800/400?{$topic}")->body())
        ->usingFileName('image.jpg')
        ->toMediaCollection('main');
}


if (! function_exists('module_setting')) {
    function module_setting($name)
    {
        return app()->basePath().'/Modules/'.$name.'/database/settings';
    }
}

// if (!function_exists('pointSettings')) {
//     function pointSettings()
//     {
//         return Cache::rememberForever('point-settings', function () {
//             return once(fn() => app(PointSettings::class));
//         });
//     }
// }
