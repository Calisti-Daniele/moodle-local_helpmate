# Changelog

All notable changes to HelpMate are documented here.

## v0.10.0
- Added `local/helpmate:usechat` capability controlling who sees the chat.
- Capability checks added to all AJAX endpoints.
- Added PHPUnit tests for the FAQ retriever, cost estimation and repository.
- Documentation: README and this changelog.

## v0.9.x
- Dashboard: usage, token and cost charts (month/week/day), estimated case
  closure rate; cost prices auto-detected from the configured model with a
  manual override; charts scroll horizontally when wider than their card.
- Email escalation with an HTML transcript layout and ticket reference.
- Model price presets for common OpenAI, Anthropic and Google models.

## v0.8.x
- Lightweight FAQ retrieval (mini-RAG), clickable activity links and safe
  Markdown rendering.

## v0.7.x
- Removed the message feedback feature.

## v0.6.x
- Persistent conversations per user and course; full Privacy API; retention
  cleanup task; AI transparency notice and context toggle.

## v0.5.x
- Custom chat button image and theme-based colours; access conditions in the
  course context.

## v0.4.x
- Course and learner context injected into the prompt; warmer assistant tone.

## v0.3.x
- Real AI replies via Moodle's AI subsystem.

## v0.2.x
- Floating chat widget UI.

## v0.1.x
- Initial skeleton, settings and guided setup.
