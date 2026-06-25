# AI Security — Opt-In

**Extension**: AI Application Security Framework

## Opt-In Prompt

The following question is automatically included in the Requirements Analysis clarifying questions when this extension is loaded:

```markdown
## Question: AI Application Security Extension
Does this project integrate AI APIs, build AI-powered features for users, or use agentic AI workflows? If so, should AI-specific security rules be enforced?

A) Yes — enforce all AI security rules (prompt injection defenses, AI output sanitization, API key management, data privacy for AI, agentic sandboxing, AI-specific threat modeling)
B) Partial — enforce AI API security only (API key management, input/output validation, rate limiting) but skip agentic and compliance rules
C) No — this project does not integrate AI APIs or build AI-powered features (skip all AI security rules)
X) Other (please describe after [Answer]: tag below)

[Answer]: 
```
