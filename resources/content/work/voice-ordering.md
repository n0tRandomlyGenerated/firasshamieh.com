---
title: Turning Arabic speech into a cart
kicker: Work — Voice ordering
lede: A customer says a grocery list in Arabic, English, or the Arabizi people actually type. The system turns it into a cart. The hard part is not transcription. It is deciding what "كندرين" means.
role: Sole engineer
stack: PHP 8.4 · Laravel 12 · Whisper · LLM structured output
status_key: building
status: ◐ In development
period: 2026
---

## The problem

Grocery ordering means typing one item at a time into a search box. People do not shop like that. They say a list: *"kinder w cashew rifai w akyas w m7arm"*.

That sentence mixes three systems of writing. Arabic script, English brand names, and Arabizi, the Latin-letter spelling of Arabic where numbers stand in for letters (7 for ح, 3 for ع, 2 for ء). Items are separated by commas or by the Arabic "و", which means "and". Each of those spellings has to resolve to a real product in a catalogue of thousands.

The pipeline has five steps. The model touches two of them.

<div class="flow">
  <div class="step"><span class="n">01</span><span class="t">Record</span><span class="d">Audio, up to 30 seconds</span></div>
  <div class="step"><span class="n">02</span><span class="t">Transcribe</span><span class="d">Whisper</span></div>
  <div class="step"><span class="n">03</span><span class="t">Extract</span><span class="d">LLM, JSON schema</span></div>
  <div class="step"><span class="n">04</span><span class="t">Match</span><span class="d">Seven scorers</span></div>
  <div class="step"><span class="n">05</span><span class="t">Confirm</span><span class="d">Customer picks, cart fills</span></div>
</div>

## Step by step

**Record and transcribe.** The client sends a short recording. The allowed formats are `audio/webm;codecs=opus`, `audio/mp4`, `audio/wav` and `audio/mpeg`, capped at thirty seconds. Transcription is a single call to Whisper, and the provider is configuration.

**Extract.** An LLM agent reads the transcript and returns structured items against a JSON schema:

```text
originalText         "كندرين وكاشو رفاعي"
name                 "كندرين"
quantity             2
unit                 null
size                 null
confidence           1.0
category             "Chocolate"
categoryConfidence   0.95
```

The instructions carry most of the domain knowledge. Split on commas, "and", and the Arabic "و". Turn informal quantities into numbers ("a couple" is 2, "a dozen" is 12). Keep unit words like bag, bottle and kg, and sizes like large and family. The same rules are given again as examples in Arabic, English and Arabizi, because the model handles all three and the examples are what keep it consistent.

**Match.** Extracted names meet a deterministic scorer. Exact name, fuzzy similarity, name contains, word overlap, description match, size match and tag match each return a score, and a composite scorer combines them into a ranked list. Every item arrives with a confidence and its alternatives.

**Confirm.** Nothing enters the cart silently. The customer sees what matched, picks or corrects, and only then is the order built.

## Decisions and tradeoffs

**The model extracts. It does not decide.** Asking a single model to both read the order and pick products from a catalogue fails in a predictable way: it invents products, or misses ones that exist. Splitting the work keeps the model away from business data and makes the match explainable and testable.

**A JSON schema instead of prose.** Extraction returns typed fields rather than a sentence that has to be parsed with regex. When the schema changes, the tests change with it.

**Deterministic matching instead of embeddings.** A vector search would cover more vocabulary. Seven scorers cover less, but every result is reproducible, every scorer has its own test, and when a match is wrong the reason is visible. For a first version that mattered more than recall.

**Provider as configuration.** Ollama locally for development and anything sensitive (qwen3.5:9b, llama3.2), OpenRouter for hosted quality. The same agent runs against either.

**The work happens off the request.** Transcription and extraction go through a queued service with retries and timeouts. The API accepts the input, returns an id, and the client polls or listens for the result.

## The refactor that made it maintainable

The first version worked and was too large: an 847-line Livewire component, a 1,287-line view, scoring written inline.

The second pass:

- three services (TranscriptMatching, AudioProcessing, ConfirmOrder) plus a state service, bringing the component to 354 lines;
- the view split into eight state partials;
- scoring moved to a Strategy pattern, seven scorer classes behind one interface, composed by the composite;
- a dead 693-line service removed.

The gain was not the line count. Each scorer became something you could reason about, and test, on its own.

## What I would change next

- **Vocabulary is the real ceiling.** The scorer is only as good as the names it can match. A synonym list per category, or an embedding fallback for the long tail, is the next step.
- **An evaluation set.** Real transcripts, run against every prompt or model change, so a regression surfaces before a customer sees it. The current tests check the scoring; they do not yet check the extraction.
- **Latency.** A thirty-second recording is a long time to wait for a cart. The queue keeps the API fast, but the end-to-end budget still needs work.
