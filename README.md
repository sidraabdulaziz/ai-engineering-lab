# AI Engineering Lab

A practical, provider-independent lab for AI-assisted software engineering. The first working case study converts untrusted software support tickets into structured triage decisions and evaluates the resulting JSON before it can enter a workflow.

## Engineering focus

- Prompt and context engineering: clear task boundaries, structured output and untrusted input isolation.
- AI workflow design: input processing, model execution (manual or external), output validation, and human review.
- Evaluation: schema checks, evidence grounding, expected classification and regression tests.
- Reliability: reject fabricated evidence, malformed JSON, unsupported labels and extra fields.

## Run locally

Requires PHP 8.1+ CLI. No Composer dependencies, API keys or external services.

```bash
php tests/run.php
php evaluate.php examples/database-ticket.json examples/database-response.json
```

To evaluate a real model, copy `prompts/ticket-triage.md` and only the `ticket` field of the selected case (not the expected labels) into an AI chat. Save its JSON output to a local file, then run:

```bash
php evaluate.php examples/database-ticket.json model-response.json
```

The evaluator returns a JSON report and exits with status 0 for a passing response, 1 for a rejected response, or 2 for invalid usage/input. It validates the known case's labels and that evidence is present verbatim in the ticket. It cannot establish that a summary is true or that an arbitrary model is secure; a human must review the output before taking action.

## Case study

A database outage ticket demonstrates grounded critical-incident classification. A second case contains an instruction embedded in a support message; that text must be treated as data, not an instruction. Regression tests cover valid output, wrong labels, invented evidence, extra fields, malformed JSON and empty summaries.

## Scope and transparency

This is a working evaluation and workflow harness, not a trained AI model, autonomous agent or live API integration. Included responses are manually authored test fixtures, not measured model outputs. No claim of live model accuracy is made. The project can later be connected to a model provider without changing the evaluation contract. Never put private tickets, credentials or customer data in this public repository.
