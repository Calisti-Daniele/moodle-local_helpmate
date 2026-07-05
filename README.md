# HelpMate (local_helpmate)

An in-course AI support assistant for Moodle 4.5+. HelpMate adds a floating
chat widget to course pages: learners can ask questions about the course and
the platform, and — when the assistant can't help — the conversation is
escalated to human support by email.

HelpMate uses Moodle's built-in **AI subsystem**, so the site administrator
configures the AI provider (e.g. OpenAI) once in Moodle; the plugin never
handles API keys.

## Features

- Floating chat widget shown on course pages (visibility controlled by a
  capability).
- Answers grounded in the learner's real context: course, activities,
  completion status and access conditions.
- Lightweight FAQ retrieval (mini-RAG): only the most relevant FAQ blocks are
  sent to the model, to keep token usage down.
- Safe Markdown rendering with clickable links to activities.
- Conversations persisted per user and course; configurable retention with a
  scheduled cleanup task.
- Email escalation to support with a formatted HTML transcript and a ticket
  reference; optional Codice Fiscale lookup.
- Admin dashboard: messages, token usage and estimated cost (prices taken from
  the configured model, with a manual override), plus an estimated case
  closure rate.
- Full Privacy API implementation; AI transparency notice; toggle to avoid
  sending progress data to the provider.
- Guided setup checklist for administrators.

## Requirements

- Moodle 4.5 or later.
- A configured AI provider in Moodle's AI subsystem with the "Generate text"
  action enabled.
- For email escalation: a configured outgoing mail (SMTP) server.

## Installation

1. Copy the plugin to `local/helpmate` in your Moodle installation.
2. Visit *Site administration → Notifications* to run the upgrade.
3. Configure it under *Site administration → Plugins → Local plugins → HelpMate*.

## Configuration

Open the guided setup at *HelpMate → Setup* and follow the checklist:
AI provider, support email, FAQ, guardrails, optional Codice Fiscale lookup,
and enabling the assistant. Costs for the dashboard are read from the model
configured in Moodle; you can override them under *HelpMate → Settings → Costs*.

## Privacy

HelpMate stores conversation messages and escalation records, and sends the
message plus a compact course context to the configured AI provider to generate
replies. All of this is declared through the Privacy API. Administrators can
disable sending progress context and set a retention period.

## Building the JavaScript

The AMD module source is in `amd/src`. After changing it, rebuild with Grunt
from your Moodle root:

```
npx grunt amd --root=local/helpmate
```

## Running the checks

```
# from your Moodle root, with moodle-plugin-ci installed
vendor/bin/moodle-plugin-ci phplint
vendor/bin/moodle-plugin-ci phpcs --max-warnings 0
vendor/bin/moodle-plugin-ci phpunit
vendor/bin/moodle-plugin-ci grunt
```

## License

GNU GPL v3 or later. See [LICENSE](LICENSE).
