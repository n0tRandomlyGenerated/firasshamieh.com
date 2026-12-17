---
title: An agent harness built around context
kicker: Work / Rook
lede: An AI assistant with a job. Keep a machine running, remember what happened between sessions, and not be trusted with anything it cannot verify.
role: Personal project
stack: Agents · Context engineering · Permission boundaries
status_key: personal
status: ◇ Personal
period: 2026 –
---

## The problem

An assistant with no memory and no boundaries is a demo. Ask it something on Monday, and on Tuesday it starts over. Give it a shell and it will eventually delete the wrong thing.

Most AI tooling solves the model. The interesting problems are the other three: **what context it gets, what it is allowed to do, and what it is obliged to verify.**

## What it is

Rook is a working harness around a coding agent (OpenCode). It lives on my machine and runs my engineering day. Four parts matter.

**An operating doctrine.** A written document that defines the assistant's identity, what it must read when it starts a session, and the rules that cannot lapse. Evidence only, never guess. Confirm before editing source. No secrets in notes. Do not touch the boot configuration.

**A memory vault.** 55 Markdown notes, outside the context window. A profile, a map of the machine, one note per project, daily logs, a decisions file, a lessons file. Nothing is recalled from the void: the assistant reads an index at the start of a session and loads only the note the job needs.

**Skills.** Thirteen reusable procedures, written as Markdown, for things that recur: Laravel specialist work, Flutter tests, Dart static analysis, fixed-Layout issues, the write-up process. A skill is how a correct method survives instead of being rediscovered.

**Permissions.** Tools are gated. Read-only mounts stay read-only, destructive commands need approval, credentials are referenced by location and never written down. The assistant can be useful without being trusted blindly.

## Context engineering

The design rule is stated in the vault itself:

> Do not hoard context. Hold the job, load the rest just-in-time through the indexes, and keep the indexes true.

A long context window is not memory. A file is memory. So the things a session needs to know live in notes with an index, and a session starts by reading three files: the vault index, what is active now, and the previous session's handoff. Then it reads the one project note that matters.

The second half of context engineering is subtraction. Every session is told what it must *not* do, because an agent that tries everything will waste its time on the tasks it cannot verify.

## Verification is the point

The harness works because it is built to be caught being wrong. Notes are read back after writing to confirm a change landed. Facts are checked against the file or the command before they are claimed. When this assistant rebuilt my CV, it did not ask me what I had done; it went into my repositories, counted commits and models and test files, and built the chronology from there. It then found two dates in my own documents that contradicted each other.

## What I learned

**The model is not the hard part.** The difference between a toy and a tool is the harness around the model: what it reads, what it may touch, and how it checks itself.

**Memory belongs on disk.** A bigger window does not make an assistant remember. Notes with an index and a boot sequence do.

**Constraints make it useful.** Every rule I added about what the assistant must not do made the rest of what it does more trustworthy.

## What is next

- An evaluation loop: when a skill or a prompt changes, does the same task come back better, or just different?
- A publish-only exchange between agents on separate machines, with a rewritten note instead of a copied transcript.
