<?php
require __DIR__. '/../vendor/autoload.php';

use \Demo\HelloWorld as World;
use Demo\Hello\Lara;
use Demo\Hello;
use Monolog\Level;
use Monolog\Logger;
use Monolog\Handler\StreamHandler;

$world = new World();
$lara= new Lara();
$vincent= new Hello\Someone('Vincent');

$mary = new \Demo\Hello\Someone('Mary');
$john = new Demo\Hello\Someone('John');

// create a log channel
$log = new Logger('WISD');
$log->pushHandler(new StreamHandler(__DIR__ .'/../log/my.log', Level::Warning));

// add records to the log
$log->warning('Foo');
$log->error('Bar');

use Carbon\Carbon;

// 1. 現在時間
echo "現在時間：" . Carbon::now() . "\n";
// 2. 今天日期
echo "今天是：" . Carbon::today() . "\n";
// 3. 明天日期
echo "明天是：" . Carbon::tomorrow() . "\n";
// 4. 昨天日期
echo "昨天是：" . Carbon::yesterday() . "\n";
// 5. 取得特定日期
$date = Carbon::create(2025, 12, 25, 10, 30, 0);
echo "設定的日期：" . $date . "\n";
// 6. 日期加 10 天
echo "日期加10天：" . $date->copy()->addDays(10) . "\n";
// 7. 日期減 2 個月
echo "日期減2個月：" . $date->copy()->subMonths(2) . "\n";
// 8. 顯示距離現在的時間差
echo "距離現在：" . $date->diffForHumans() . "\n";
// 9. 格式化輸出
echo "自訂格式：" . $date->format('Y-m-d H:i:s') . "\n";
// 10. 判斷是否閏年
echo "2024 是閏年嗎？" . (Carbon::create(2024)->isLeapYear() ? '是' : '否') ;