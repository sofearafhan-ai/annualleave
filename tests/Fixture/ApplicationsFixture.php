<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * ApplicationsFixture
 */
class ApplicationsFixture extends TestFixture
{
    /**
     * Init method
     *
     * @return void
     */
    public function init(): void
    {
        $this->records = [
            [
                'id' => 1,
                'user_id' => 1,
                'category' => 'Lorem ipsum dolor sit amet',
                'start_date' => '2026-01-27',
                'end_date' => '2026-01-27',
                'total_date' => 1,
                'application_date' => '2026-01-27',
                'reason' => 'Lorem ipsum dolor sit amet',
                'status' => 1,
                'created' => '2026-01-27 23:59:53',
                'modified' => '2026-01-27 23:59:53',
            ],
        ];
        parent::init();
    }
}
