<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\Api\Issue\CustomerIssueStoreRequest;
use App\Http\Requests\Api\Issue\DriverIssueStoreRequest;
use App\Model\Issue;
use DB;
use Exception;

class IssueController extends ApiController
{
    public function createCustomer(CustomerIssueStoreRequest $request)
    {
        try {
            DB::BeginTransaction();
            Issue::createCustomer($request);
            DB::commit();
            return $this->ok('');
        } catch (Exception $e) {
            report($e);
            return $this->fail($e->getMessage(), 500);
        }
    }

    public function listDriver()
    {
        try {
            return $this->ok([
                [
                    'icon' => 'icon',
                    'issue'  =>  'ឈប់យកប័ណ្ណគយអោយទីស្នាក់ការគយត្រួតពិនិត្យ (ឆ្លងកាត់គយ)'
                ],
                [
                    'icon' => 'icon',
                    'issue'  =>  'ឈប់ពិនិត្យរថយន្ត (ពិនិត្យកង់ ពិនិត្យប៊ូឡុងតាកេ ករណីរថផ្លូវឆ្ងាយ)'
                ],
                [
                    'icon' => 'icon',
                    'issue'  =>  'ឈប់សមត្ថកិច្ច (នគរបាលចរាចរណ៍) ត្រួតពិនិត្យរថយន្ត រឺឯកសាររថយន្ត'
                ],
                [
                    'icon' => 'icon',
                    'issue'  =>  'ឈប់ប៉ះកង់ឡាន'
                ],
                [
                    'icon' => 'icon',
                    'issue'  =>  'រថយន្តមានបញ្ហា (ខូច)'
                ],
                [
                    'icon' => 'icon',
                    'issue'  =>  'ឧប្បត្តិហេតុ រឺគ្រោះថ្នាក់ចរាចរណ៍'
                ],
                [
                    'icon' => 'icon',
                    'issue'  =>  'ឈប់ហូបបាយ'
                ],
                [
                    'icon' => 'icon',
                    'issue'  =>  'ឈប់សំរាក់តាមផ្លូវ (ដេកតាមផ្លូវ)'
                ],
                [
                    'icon' => 'icon',
                    'issue'  =>  'ឈប់បង់បេន'
                ],
                [
                    'icon' => 'icon',
                    'issue'  =>  'ឈប់លាងរថយន្ត'
                ],
                [
                    'icon' => 'icon',
                    'issue'  =>  'ឈប់ឡើងជញ្ជីង'
                ],
                [
                    'icon' => 'icon',
                    'issue'  =>  'ឈប់ស្ទះចរាចរណ៍ ផ្លូវបិទ ផ្លូវខូច (នៅខាងមុខមានឧបសគ្គ)'
                ]
            ]);
        } catch (Exception $e) {
            report($e);
            return $this->fail($e->getMessage(), 500);
        }
    }

    public function createDriver(DriverIssueStoreRequest $request)
    {
        try {
            DB::BeginTransaction();
            Issue::createDriver($request);
            DB::commit();
            return $this->ok('');
        } catch (Exception $e) {
            report($e);
            return $this->fail($e->getMessage(), 500);
        }
    }
}
