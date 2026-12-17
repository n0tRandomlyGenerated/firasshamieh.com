---
title: Nine years in the newsroom
kicker: Work / WhiteBeard
lede: WhiteBeard builds the newsroom platform behind publications like An-Nahar and L'Orient-Le Jour. For nine years I helped keep that platform publishing every day, and built one of its video products from nothing to production.
role: Senior Software Engineer (2019–2023) · Senior Software Developer (2014–2019)
stack: PHP · WhiteBeard News Suite · MySQL · JavaScript
status_key: archived
status: ○ Archived
period: 2014 – 2023
---

## The setting

WhiteBeard is a Beirut-born newsroom technology company, founded in 2011 as a spin-off from the daily L'Orient-Le Jour, with offices in Beirut and Amsterdam. Its product, the News Suite, is the system a newsroom runs on: writing and planning, publishing, video, comments, analytics, subscriptions and e-commerce.

Its customers are newspapers and publishers across the Middle East, including An-Nahar, L'Orient-Le Jour, Raseef22 and Fatafeat. By the company's own count the platform supports more than 2,000 journalists across 30 newsrooms.

I joined in April 2014 as a Senior Software Developer, became Senior Software Engineer in November 2019, and left at the end of 2023. The team was small, seven to ten people in the group I worked with, and most of us carried three or four client projects at the same time.

## What I worked on

| Project | What it was | What I did |
|---|---|---|
| **An-Nahar** | One of the Middle East's major daily newspapers, on WhiteBeard's CMS | Maintenance, features and bug fixes; expanded the backend CMS and archiving system; some front end |
| **An-Nahar TV** | The paper's video-on-demand platform | Built the first version from nothing to production as lead developer |
| **Eurosport Arabia** | Regional sports portal, Arabic and French, 19 countries | Built the data ingestion layer behind live scores, live blogs and match data |
| **UNESCO** | 8 to 10 country websites across the Arab region | Led the migration and backend development; advised on information architecture |
| **SURUS** | Money exchange | Backend for several distinct user types, with external API integrations |
| **Metagroup MDSP** | Digital marketing campaign management | Backend integrating the Facebook, Snapchat and Google advertising APIs |
| **Al-Qabas** | Kuwaiti daily newspaper | Pre-launch feedback loop and on-site training for the website team |
| **Jamalouki, Khoolood** | Magazine and memorials platforms | Multilingual content, archiving, newsletter delivery, sub-seller interfaces |
| **Laha, Baldati, Molnlycke** | Publishing and medical-supplies clients | CMS and site builds |

## Two kinds of work

Those nine years contained two opposite jobs, and the useful lesson is in the difference.

**One was keeping something big alive.** When I joined, an-Nahar.com was already running on WhiteBeard's CMS, already carrying a national newspaper's archive and its readers. My work there was maintenance, features, bug fixes, and extending the backend CMS and the archiving system. Over time my part narrowed as someone else took over the account, which is how client work goes. WhiteBeard's own case study has An-Nahar going from 300,000 monthly users in 2012 to 5 million in 2018. I did not build that system from scratch and I will not claim it. What I did was keep it standing and make it bigger.

**The other was building from zero.** An-Nahar TV was the paper's video-on-demand platform. I built the first version from nothing to production as lead developer, on WhiteBeard's framework, with the CTO reviewing my code. Video processing and delivery, playback quality control, subscription tiers. I wrote the large majority of it.

The first kind of work teaches you to change a system you did not write without breaking it. The second teaches you to make the decisions when there is nobody else to make them. I have needed both every year since.

## Live data

Eurosport Arabia is the other project from that time that still shapes how I think about systems. The portal ran in Arabic and French across nineteen MENA countries, and it could not be late: live scores, live blogs and match data had to arrive in step with a match that was already under way.

I built the data ingestion layer behind that live coverage. A scoreboard is a promise. If the page says 1-0 and the goal was three minutes ago, the reader is gone. That work is the reason I later reached for WebSockets the moment a product involved something changing in real time, and why the 3annak dispatch layer was designed around offers, expiry and retries instead of a simple HTTP request.

## The rest of the bench

A lot of the job sat between projects:

- **Migration is never a file copy.** On UNESCO's eight to ten country sites, the backend and the content mattered as much as the layout. An organisation does not lose its archive because a site gets redesigned, and doing the migration meant being responsible for both.
- **The people who use the system are the real spec.** On Al-Qabas I ran the pre-launch feedback loop and trained the website team on site. On UNESCO I advised on information architecture. Editors know their workflow better than any ticket does, and the fastest way to learn it is to sit with them.
- **Small team, many projects.** Three or four client projects at once, in a team of seven to ten. I mentored two junior developers day to day and reviewed their code. There was no formal pull-request ceremony in 2014; the review happened at the desk, and it worked because everyone was close enough to ask.

## What I take from it

**Publishing is an uptime business.** A newsroom does not care that your migration window is convenient. The site is being read right now, usually from several countries at once, and the cost of being wrong is public.

**Legacy code is a customer's history.** Archiving is not a folder you move. It is a newspaper's entire record of what it published, and the day someone searches for a story from 1998, the system has to answer.

**Constraints make you faster.** Nine years of a mature platform, a small team and constant deadlines is a good education in doing the simple thing first, testing the risky part twice, and knowing exactly what you changed before you deploy it.

## What I would change, looking back

- **Write more down.** A small team runs on shared memory until someone leaves. A written map of what I had built would have made every handover shorter.
- **Keep the handover explicit.** My part of An-Nahar narrowed over time as someone else took over the account. That is normal in client work, but it would have gone quicker with a document instead of a conversation.
- **Nothing about the work itself.** It was the right place to spend nine years.
