<?php

namespace Candidacy\Domain\Events;

class DomainEventPublisher
{
    private static ?DomainEventPublisher $instance = null;

    /**
     * @var DomainEventSubscriber[]
     */
    private array $subscribers = [];

    public function subscribe(DomainEventSubscriber $subscriber): void {
        $this->subscribers[] = $subscriber;
    }

    public function publish(DomainEvent $domainEvent): void {
        foreach ($this->subscribers as $subscriber) {
            if ($subscriber->isSubscribedTo($domainEvent)) {
                $subscriber->handle($domainEvent);
            }
        }
    }

    public function subscribers(): array
    {
        return $this->subscribers;
    }

}