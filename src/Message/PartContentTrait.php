<?php
declare(strict_types=1);
/**
 * Pop PHP Framework (https://www.popphp.org/)
 *
 * @link       https://github.com/popphp/popphp-framework
 * @author     Nick Sagona, III <nick@popphp.org>
 * @copyright  Copyright (c) 2009-2026 Nick Sagona, III
 * @license    https://www.popphp.org/license     New BSD License
 */

namespace Pop\Mail\Message;

/**
 * Adds getContent()/setContent() convenience accessors on top of
 * Pop\Mime\Part, which has no direct equivalents.
 *
 * @category   Pop
 * @package    Pop\Mail
 * @author     Nick Sagona, III <nick@popphp.org>
 * @copyright  Copyright (c) 2009-2026 Nick Sagona, III
 * @license    https://www.popphp.org/license     New BSD License
 * @version    5.0.0
 */
trait PartContentTrait
{

    /**
     * Get content
     *
     * @return ?string
     */
    public function getContent(): ?string
    {
        return $this->hasBody() ? $this->getBody()->getContent() : null;
    }

    /**
     * Set content
     *
     * @param  string $content
     * @return static
     */
    public function setContent(string $content): static
    {
        $this->setBody($content);
        return $this;
    }

    /**
     * Render as an array of lines
     *
     * @return array
     */
    public function renderAsLines(): array
    {
        $lines = explode("\r\n", $this->render());
        return array_map('trim', $lines);
    }

}
