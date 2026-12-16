<?php

/**
 * This file is part of a Spipu Bundle
 *
 * (c) Laurent Minguet
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

declare(strict_types=1);

namespace Spipu\UiBundle\Service\Ui;

use Spipu\CoreBundle\Entity\EntityInterface;

interface ShowManagerInterface extends UiManagerInterface
{
    public function setResource(EntityInterface $resource): ShowManagerInterface;

    public function isHiddenValue(string $field): bool;
}
