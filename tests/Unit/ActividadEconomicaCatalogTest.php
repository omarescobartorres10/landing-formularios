<?php

namespace Tests\Unit;

use App\Services\ActividadEconomicaCatalog;
use Tests\TestCase;

class ActividadEconomicaCatalogTest extends TestCase
{
    public function test_it_reads_only_the_coded_activities_from_the_source_workbook(): void
    {
        $activities = app(ActividadEconomicaCatalog::class)->all();

        $this->assertCount(774, $activities);
        $this->assertSame('01111 - Cultivo de cereales excepto arroz y para forrajes', $activities[0]);
        $this->assertNotContains('CÓDIGO - ACTIVIDADES ECONÓMICAS', $activities);
        $this->assertLessThanOrEqual(255, max(array_map('mb_strlen', $activities)));
    }
}