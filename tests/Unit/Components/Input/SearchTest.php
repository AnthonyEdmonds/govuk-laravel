<?php

namespace AnthonyEdmonds\GovukLaravel\Tests\Unit\Components\Input;

use AnthonyEdmonds\GovukLaravel\Tests\TestCase;
use NunoMaduro\LaravelMojito\ViewAssertion;

class SearchTest extends TestCase
{
    public function test(): void
    {
        $this->makeSearchInput()
            ->first('.app-search-bar input')
            ->hasAttribute('id', 'my-id')
            ->hasAttribute('name', 'my-name')
            ->hasAttribute('value', 'my-value');
    }

    public function testHasOldValue(): void
    {
        $this->setRequestOld([
            'my-name' => 'old-value',
        ]);

        $this->makeSearchInput()
            ->first('.app-search-bar input')
            ->hasAttribute('value', 'old-value');
    }

    protected function makeSearchInput(): ViewAssertion
    {
        return $this->assertView('govuk::components.input.search', [
            'id' => 'my-id',
            'name' => 'my-name',
            'value' => 'my-value',
        ]);
    }
}
