<?php

declare(strict_types=1);

namespace Spipu\UiBundle\Tests\Unit\Form\Options;

use PHPUnit\Framework\Attributes\CoversNothing;
use Spipu\UiBundle\Form\Options\OptionsInterface;
use PHPUnit\Framework\TestCase;

#[CoversNothing]
abstract class AbstractTestCase extends TestCase
{
    abstract public function getOption(): OptionsInterface;

    abstract public function getValues(): array;

    public function testValues(): void
    {
        $option = $this->getOption();
        $values = $this->getValues();

        $this->assertSame(OptionsInterface::TRANSLATABLE_FILE, $option->getTranslatableType());

        $this->assertSame($values, $option->getOptions());
        $this->assertSame(['' => ' '] + $values, $option->getOptionsWithEmptyValue());

        $this->assertSame(array_flip($values), $option->getOptionsInverse());
        $this->assertSame([' ' => ''] + array_flip($values), $option->getOptionsWithEmptyValueInverse());

        $this->assertSame(true, $option->hasKey(false));
        $this->assertSame(true, $option->hasKey(0));
        $this->assertSame(true, $option->hasKey('0'));

        $this->assertSame(true, $option->hasKey(true));
        $this->assertSame(true, $option->hasKey(1));
        $this->assertSame(true, $option->hasKey('1'));

        $this->assertSame(false, $option->hasKey(2));
        $this->assertSame(false, $option->hasKey(null));

        $this->assertNotNull($option->getValueFromKey(false));
        $this->assertNotNull($option->getValueFromKey(0));

        $this->assertNotNull($option->getValueFromKey(true));
        $this->assertNotNull($option->getValueFromKey(1));

        $this->assertNull($option->getValueFromKey(2));
        $this->assertNull($option->getValueFromKey(null));

        $option->resetOptions();
    }
}
