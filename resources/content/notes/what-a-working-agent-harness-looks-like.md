---
title: What a working agent harness looks like
kicker: Note
date: December 2026
lede: Most people meet an AI assistant as a chat window: one context, no memory of yesterday, no boundaries. The interesting engineering is everything around the model.
---

## The chat window fallacy

Ask a chat model to fix a bug in a codebase it has never seen, and it will guess. Ask it again tomorrow and it starts from zero. Give it a shell and it will eventually run the wrong command. None of that is a model problem. It is a harness problem.

A harness is the set of things you put around the model: what it knows, what it remembers, what it is allowed to do, and how it checks itself. I built one for my own work. I call it Rook. These are the parts that turned out to matter.

## 1. A written doctrine

The first file is not code. It is a page of rules: who the assistant is, what it must read before it does anything, and the rules that cannot lapse.

Mine says: evidence only, never guess. Confirm before editing source. No secrets in notes. Do not touch the boot configuration. It also says what the assistant should *not* try to do. A short list of refusals saves more time than a long list of capabilities.

## 2. Memory outside the window

A context window is not memory. Tomorrow the window starts empty again. So memory lives on disk, in a vault of about 55 Markdown notes: a map of the machine, one note per project, daily logs, a decisions file, a lessons file.

The rule is not "load everything". It is: load the index, then load the one note the job needs. A session begins by reading three files: the vault index, what is active now, and the previous session's handoff. Then it reads the one project note that matters.

That last part is what most people get wrong. A bigger window is not the answer. Selection is.

## 3. Skills

Anything I do more than once becomes a written procedure: how to add a test suite to a Flutter app, how to run Dart static analysis, how to review a Laravel codebase for a specific pattern. A skill is a Markdown file with a name and a trigger. The assistant reads it when the task matches.

The point is not automation. It is not re-deriving the same method every week. A good skill includes the dead ends, because the dead ends are most of the cost.

## 4. Permissions

The assistant can read most of the machine, and write in a narrow set of places. Sensitive mounts are read-only. Destructive commands need approval. Credentials are referenced by where they live, never copied into notes or logs.

This matters less for safety than for behaviour. When the tool surface is small, you find out quickly if the task was worth doing. An assistant that can do anything spends its time doing irrelevant things.

## 5. Verification

The last part is the one I would keep if I had to drop the rest. Every claim is checked against the file or the command, not against memory. Notes are read back after writing to confirm the change landed. If the assistant says a deploy succeeded, something queried the live site.

It works best on concrete jobs. When I rebuilt my CV recently, the assistant did not ask me what I had done. It went into the repos, counted commits, models, migrations and test files, and built the chronology from there. Then it found two dates in my own documents that contradicted each other, and made me fix both. That is not a demo of a language model. That is a small system that did what it was told and showed its working.

## What I would tell anyone building one

**The model is the easy part.** The difference between a toy and a tool is the harness: what it reads, what it may touch, and how it checks itself.

**Write down the rules before you write the prompts.** The doctrine survives a model change. Prompt tricks do not.

**Design for subtraction.** Every rule about what the assistant must not do made the rest of what it does more trustworthy.

**Memory belongs on disk.** A bigger window does not make an assistant remember. Notes with an index and a boot sequence do.

**Make it show its work.** An assistant that says "done" is worth nothing. One that says "done, here are the three files I read and the command I ran" is worth having.

There is a longer version of this on the [Rook work page](/dev/work/rook). The short version is that after a year of using it, I no longer think about the model. I think about what I let it read and how I catch it being wrong.
