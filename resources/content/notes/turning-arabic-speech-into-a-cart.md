---
title: Turning Arabic speech into a cart
kicker: Note
date: December 2026
lede: A grocery order can arrive in Arabic script, in English, or in Arabizi, the Latin spelling where numbers stand in for letters. Here is how the pipeline reads all three, and where it still breaks.
---

## The input

Type a grocery list the way people in Beirut actually write one and it looks like this:

```
kinder w cashew rifai w akyas w m7arm
```

That is one order for kinder, Rifai cashews, tissues and napkins. Arabic speakers do this constantly. The "<bdi>و</bdi>" is "and". And many words are written in Arabizi, where digits stand in for Arabic letters: 7 is <bdi>ح</bdi>, 3 is <bdi>ع</bdi>, 2 is <bdi>ء</bdi>, 5 is <bdi>خ</bdi>. So `m7arm` is <bdi>محارم</bdi>, `7ameer` is <bdi>حمير</bdi>, and `2astal` is <bdi>أستاذ</bdi>. The number is a letter.

Others type the same list in Arabic script. Others in English. Some mix all three in one sentence, which is the most common case.

A voice-ordering feature starts with that mess. The pipeline is the easy part.

## The shape

Five steps, and the model touches two of them.

1. **Record** — audio from the phone, up to thirty seconds.
2. **Transcribe** — Whisper turns it into text. Still one of the three scripts.
3. **Extract** — an LLM with a JSON schema returns structured items.
4. **Match** — seven deterministic scorers rank products from the catalogue.
5. **Confirm** — the customer sees what matched, fixes anything, and adds to cart.

I go into the architecture on the [voice ordering case study](/dev/work/voice-ordering). This note is about the two unglamorous parts: the schema and the scorer.

## What the model is allowed to return

The schema is the contract. A model that returns prose is a model you have to parse, and parsing prose is where bugs live. So the extraction returns typed fields:

```json
{
  "originalText": "كندرين",
  "name": "كندر",
  "quantity": 2,
  "unit": null,
  "size": null,
  "confidence": 1.0,
  "category": "Chocolate",
  "categoryConfidence": 0.95
}
```

`originalText` is what the model heard, kept so a human can see the source. `name` is the cleaned product phrase. `confidence` is the model's own certainty, shown to the user and used to decide whether to ask for confirmation. Nothing else touches the cart.

The prompt does a lot of the work that code used to. Item separation rules: commas, "and", and the Arabic "<bdi>و</bdi>". Quantity mapping: "a couple" is 2, "a dozen" is 12, "half a dozen" is 6. Units and sizes are preserved as words, because "large" matters for bottles of water. And the same rules are given again as examples in Arabic, English and Arabizi. The examples are not decoration; they are what keeps a multilingual model consistent across the three scripts.

## The matching is not the model

Once the model has said "<bdi>كندر</bdi>", the question is which product that is. The answer is a scorer, not a similarity search.

Seven strategies each return a score for a candidate product: exact name, fuzzy similarity, substring, word overlap, description match, tag match and size match. A composite sums them into a ranked list. Each item carries its best match and its alternatives, and the customer confirms.

Why not embeddings, which would handle more vocabulary? Because a deterministic scorer is explainable and testable. When a match is wrong you can see which scorer was wrong. A vector search is a black box that is usually right, and "usually" is not a property you want when a wrong product is added to someone's cart. The cost is coverage: the scorer can only match names that are in the catalogue or close to them.

## Where it still breaks

**Vocabulary.** `m7arm` works because the catalogue has <bdi>محارم</bdi> and the text is close enough. A slang name for a snack that is not the product's name will miss. A synonym list per category, or an embedding fallback for the long tail, is the obvious next thing.

**Evaluation.** The tests cover the scorer. They do not cover the extraction, which is the part that changes whenever the prompt or model changes. A set of real transcripts, run against every change, is the piece that turns this from a demo into something you can trust.

**Latency.** Thirty seconds of audio plus two model calls is a long time to wait for a cart. The queue keeps the API fast, but the user is still waiting.

## What I took from building it

Split the work: the model understands language, the code owns the business. Keep the model's output typed. Never let a model's guess reach the database without a confirmation step. None of this is specific to Arabic. The Arabic is what made me learn it.
