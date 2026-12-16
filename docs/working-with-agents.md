# Agent work must explain its purpose and decisions

For feature and architecture work, an agent must explain the goal, why the approach fits BiciPola, what alternatives it considered, and what each implementation phase changes.

**Why**: The project owner wants to use agents while understanding the domain, the architecture, and the reason behind each change.

**Not enforced**: A linter can check names and dependencies, but it cannot reliably judge whether an explanation gives the correct reason for a decision. The agent follows this convention through `AGENTS.md`; the project owner reviews plans, progress reports, and pull requests.

## Examples

### Good

Before a feature that affects a domain rule, the agent presents a short plan with:

- The user problem and intended behavior.
- The relevant domain and architecture decisions.
- The proposed approach, a simpler alternative, and the trade-offs.
- The modules or files likely to change.
- Acceptance criteria and the checks that will provide evidence.
- Any technical concept that may need explanation.

The agent waits for the project owner's go-ahead before changing domain behavior, architecture, infrastructure, dependencies, or public contracts. During implementation, the agent reports each phase in plain language, including what changed, why, and the actual check results.

### Bad

The agent adds a library, pattern, or new abstraction, then reports only that the code is complete. The project owner cannot see what problem the change solves or what simpler options were considered.
