---
title: Realtime dispatch with Laravel Reverb
kicker: Note
date: December 2026
lede: Moving a driver offer from pending to accepted over WebSockets, and the things that go wrong between those two states.
---

## The moment

On 3annak, an order is confirmed and a driver has to be found. The system offers the trip to a driver. If they accept, the order is theirs. If they don't answer in time, it moves on.

The obvious version is a table of offers and a worker polling it. That works, and it feels broken: the driver is looking at the phone wondering if they got the job. The fix is realtime. The trap is trusting the realtime.

## The state is in the database

An offer has a lifecycle. It is created, offered, maybe expired, maybe retried. It ends accepted. That lifecycle lives in PostgreSQL, and it is the only source of truth.

An event is a notification, not a transaction. When the app receives "you have an offer", it does not call anything to claim it. It shows the offer, the driver taps accept, and the app sends an HTTP request. The server checks inside a transaction that the offer is still offered and has not expired, and only then writes the assignment. Two drivers tapping at the same instant on the same offer: one wins, the other gets a "no longer available" response and the WebSocket event tells them why.

Broadcasting first and writing second is the classic bug. Laravel's `ShouldDispatchAfterCommit` (or `afterCommit` on the job) attaches the event to the commit: no row, no broadcast.

## Channels and auth

Laravel Reverb handles the WebSockets. The mobile client authenticates with Sanctum, and `/broadcasting/auth` authorises the private channels. Each driver gets their own channel for offers and assignments. Order state goes to channels only for the parties involved, never around the open network.

The events are small: IDs, a little state. `OrderOffered`, `OrderAssigned`, `OrderConfirmed`, `OrderLocationUpdatedEvent`, `DriverLocationUpdated`. The client treats each event as "the state has changed, fetch the details", not as a payload that is itself the new truth. That keeps the event contract narrow and means a dropped event is a delay rather than a corruption.

## Expiry is server-side

An offer has an expiry timestamp. The client can display a countdown, but the clock that matters is the server's. When an accept comes in, it is checked against the stored expiry. A queued job fires if nobody responds, moves the offer to expired, and starts the retry path.

Never trust the client's clock or its optimistic UI. A phone that thinks the offer is still open is a phone that will dial the wrong number.

## Reconnection

Phones lose sockets. The app reconnects; the channel authorises again; the driver gets whatever is current. On reconnect the client does not replay missed events. It refreshes from the API, gets pending offers and active orders, and the realtime stream takes over from there.

That split is the design decision that makes it work in practice: HTTP for state, WebSockets for latency. If a connection drops, the app is never wrong, only slower. Real realtime systems fail at this boundary: they assume the socket is reliable. The socket is a convenience.

## What I would do again

- **Private channels only.** No order detail in a public channel, ever.
- **No personal data in an event payload.** Phone numbers, addresses and names stay behind the API.
- **Event fakes in tests.** Pest feature tests cover the state transitions with the broadcast faked; nothing needs a running WebSocket server to prove an offer expires.
- **Small payloads, named clearly.** `DriverLocationUpdated` carries coordinates, nothing else.

## What I would change

- **Event naming discipline.** One draft event had a singular/plural confusion that took longer to debug than it should have.
- **Separate channels for the driver and the customer** sooner. They have different needs and different leak risks.
- **Metrics from day one.** Offer latency and accept rate are the numbers a dispatch system lives on.

The longer write-up, including the stock and voice features that share the same platform, is on the [3annak page](/dev/work/3annak).
