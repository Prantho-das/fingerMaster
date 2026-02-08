<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Device;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class IclockUpdateController extends Controller
{
    public function handshake(Request $request)
    {
        $sn = $request->query('SN') ?? $request->input('SN');
        if (!$sn) {
            Log::warning('Handshake missing SN', $request->all());
            return response('Bad Request', 400);
        }

        Log::info("Device handshake: SN={$sn}", $request->all());

        Device::updateOrCreate(
            ['sn' => $sn],
            [
                'ip'          => $request->ip(),
                'last_active' => now(),
                'user_agent'  => $request->userAgent() ?? 'unknown',
            ]
        );

        if (!$request->has('options')) {
            return 'OK';
        }

        // Common real-world options (adjust as per your devices/firmware)
        $options = [
            "GET OPTION FROM: {$sn}",
            "Stamp=9999",
            "OpStamp=" . time(),
            "ErrorDelay=60",
            "Delay=30",
            "ResLogDay=18250",
            "ResLogDelCount=10000",
            "ResLogCount=50000",
            "TransTimes=00:00;14:05",
            "TransInterval=1",
            "TransFlag=1111000000", // realtime push enabled
            "Realtime=1",
            "Encrypt=0",
        ];

        return implode("\r\n", $options) . "\r\n";
    }

    public function receiveRecords(Request $request)
    {
        $sn = $request->query('SN') ?? $request->input('SN');
        $table = $request->query('table') ?? $request->input('table');

        if (!$sn || !$table) {
            Log::warning('cdata missing SN or table', $request->all());
            return response('Parameter error', 400);
        }

        Device::updateOrCreate(
            ['sn' => $sn],
            [
                'ip'          => $request->ip(),
                'last_active' => now(),
            ]
        );

        $content = $request->getContent();
        if (empty($content)) {
            return 'OK: 0';
        }

        Log::debug("Device {$sn} uploaded to table {$table}", ['content' => Str::limit($content, 500)]);

        $lines = preg_split('/\r\n|\r|\n/', trim($content));
        $count = 0;

        if ($table === 'ATTLOG') {
            foreach ($lines as $line) {
                $line = trim($line);
                if (empty($line)) continue;

                $data = preg_split('/\s+/', $line); // more flexible than \t

                if (count($data) < 2) continue;

                $biometricId = $data[0];
                $timestampStr = $data[1] . (isset($data[2]) ? ' ' . $data[2] : '');

                try {
                    $timestamp = Carbon::createFromFormat('Y-m-d H:i:s', $timestampStr)
                        ?? Carbon::parse($timestampStr);
                } catch (\Exception $e) {
                    Log::warning("Invalid timestamp in ATTLOG", ['line' => $line, 'sn' => $sn]);
                    continue;
                }

                $status = (int) ($data[3] ?? 0);
                $type   = (int) ($data[4] ?? 0);
                $verified = (int) ($data[5] ?? 0); // if present

                $user = User::where('biometric_id', $biometricId)->first();

                Attendance::create([
                    'device_sn'    => $sn,
                    'user_id'      => $user?->id,
                    'biometric_id' => $biometricId,
                    'timestamp'    => $timestamp,
                    'status'       => $status,
                    'type'         => $type,
                    'verified'     => $verified,
                ]);

                $count++;
            }
        } elseif ($table === 'OPERLOG') {
            // Usually user enroll / delete / admin actions
            Log::info("OPERLOG from {$sn}", ['content' => $content]);
            $count = count(array_filter($lines));
        } else {
            Log::info("Unknown table {$table} from {$sn}", ['content' => Str::limit($content, 300)]);
            $count = count(array_filter($lines));
        }

        return "OK: {$count}";
    }

    public function getrequest(Request $request)
    {
        $sn = $request->query('SN') ?? $request->input('SN');
        if (!$sn) return 'ERROR';

        Device::where('sn', $sn)->update(['last_active' => now()]);

        // For now — no commands
        // Later you can return: C:1:REBOOT   or   C:123:UPGRADE url=...
        return 'OK';
    }

    public function devicecmd(Request $request)
    {
        $sn = $request->query('SN') ?? $request->input('SN');
        $content = trim($request->getContent());

        Log::info("Device {$sn} command result", ['content' => $content]);

        return 'OK';
    }

    public function test(Request $request)
    {
        return response()->json([
            'status' => 'ok',
            'ip'     => $request->ip(),
            'time'   => now()->toDateTimeString(),
        ]);
    }
}
