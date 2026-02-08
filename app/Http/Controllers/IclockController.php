<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Device;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class IclockController extends Controller
{
    public function handshake(Request $request)
    {
        $sn = $request->input('SN');
        Log::info("Handshake request from SN: $sn", $request->all());

        // Register or update device
        Device::updateOrCreate(
            ['sn' => $sn],
            [
                'ip' => $request->ip(),
                'last_active' => now(),
            ]
        );

        if (! $request->has('options')) {
            return 'OK';
        }

        $response = [
            "GET OPTION FROM: {$sn}",
            'Stamp=9999',
            'OpStamp='.time(),
            'ErrorDelay=60',
            'Delay=30',
            'ResLogDay=18250',
            'ResLogDelCount=10000',
            'ResLogCount=50000',
            'TransTimes=00:00;14:05',
            'TransInterval=1',
            'TransFlag=1111000000',
            'Realtime=1',
            'Encrypt=0',
        ];

        return implode("\r\n", $response);
    }

    public function receiveRecords(Request $request)
    {
        $sn = $request->input('SN');
        $table = $request->input('table');

        // Update device status
        Device::updateOrCreate(
            ['sn' => $sn],
            [
                'last_active' => now(),
                'ip' => $request->ip(),
            ]
        );

        $content = $request->getContent();
        Log::info("Device $sn uploaded data to $table:\n".$content);
        $lines = preg_split('/\r\n|\r|\n/', $content);
        $count = 0;

        if ($table === 'ATTLOG') {
            foreach ($lines as $line) {
                if (empty(trim($line))) {
                    continue;
                }

                $data = explode("\t", $line);
                // ATTLOG Format: BiometricID  Timestamp   Status  Type    Unused  Unused
                if (count($data) >= 2) {
                    $biometricId = trim($data[0]);
                    $timestamp = trim($data[1]);
                    $status = isset($data[2]) ? trim($data[2]) : 0;
                    $type = isset($data[3]) ? trim($data[3]) : 0;

                    // Find user by biometric_id
                    $user = User::where('biometric_id', $biometricId)->first();

                    Attendance::create([
                        'device_sn' => $sn,
                        'user_id' => $user ? $user->id : null,
                        'biometric_id' => $biometricId,
                        'timestamp' => Carbon::parse($timestamp),
                        'status' => $status,
                        'type' => $type,
                    ]);
                    $count++;
                }
            }
        } elseif ($table === 'OPERLOG') {
            Log::info("Device $sn OPERLOG: ".$content);
            $count = count(array_filter($lines));
        } else {
            Log::info("Device $sn table $table: ".$content);
            $count = count(array_filter($lines));
        }

        return 'OK: '.$count;
    }

    public function getrequest(Request $request)
    {
        $sn = $request->input('SN');

        // Update device status
        Device::updateOrCreate(
            ['sn' => $sn],
            [
                'last_active' => now(),
                'ip' => $request->ip(),
            ]
        );

        return 'OK';
    }

    public function devicecmd(Request $request)
    {
        $sn = $request->input('SN');
        $content = $request->getContent();

        Log::info("Device $sn Command Result: ".$content);

        return 'OK';
    }

    public function test(Request $request)
    {
        Log::info('Test request', $request->all());

        return 1;
    }
}
