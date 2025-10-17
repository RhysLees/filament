<?php

namespace Filament\Schemas\Components\Concerns;

use Closure;

trait CanListen
{
    protected string | Closure | null $listenChannel = null;

    protected string | Closure | null $listenEvent = null;

    protected bool $listenIsPrivate = true;

    public function listen(
        string | Closure $listenChannel,
        string | Closure $listenEvent,
        bool $listenIsPrivate = true
    ): static {
        $this->listenChannel = $listenChannel;
        $this->listenEvent = $listenEvent;
        $this->listenIsPrivate = $listenIsPrivate;

        return $this;
    }

    public function listenPrivate(string | Closure $listenChannel, string | Closure $listenEvent): static {
        return $this->listen(listenChannel: $listenChannel, listenEvent: $listenEvent, listenIsPrivate: true);
    }

    public function listenPublic(string | Closure $listenChannel, string | Closure $listenEvent): static {
        return $this->listen(listenChannel: $listenChannel, listenEvent: $listenEvent, listenIsPrivate: false);
    }

    public function getListenChannel(): ?string
    {
        return $this->evaluate($this->listenChannel);
    }

    public function getListenEvent(): ?string
    {
        return $this->evaluate($this->listenEvent);
    }

    public function getListenIsPrivate(): bool
    {
        return $this->evaluate($this->listenIsPrivate);
    }

    public function getCanListen(): bool
    {
        return filled($this->getListenChannel()) && filled($this->getListenEvent());
    }
}
