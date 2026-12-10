<?php

namespace Tests\Feature;

use Illuminate\Support\Carbon;
use Tests\TestCase;

class TrackingCodeYearTest extends TestCase
{
    public function test_tracking_forms_show_the_current_year_in_declaration_code_examples(): void
    {
        Carbon::setTestNow('2027-01-01 00:00:00');

        try {
            $this->get(route('seguimiento.index'))
                ->assertOk()
                ->assertSee('2027-00123', false)
                ->assertSee('DECL-2027-00123', false);

            $this->get(route('comprobante-pago.index'))
                ->assertOk()
                ->assertSee('2027-00093', false)
                ->assertSee('DECL-2027-00093', false);
        } finally {
            Carbon::setTestNow();
        }
    }
}