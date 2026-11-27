# Git commit history plan

No Git repository or history was accessible. The following is a prospective development plan, not a claim that commits already exist. Do not fabricate or backdate historical work.

| Milestone | Suggested commit message |
|---|---|
| Initial application and schema | `feat: initialize visitor registration and database` |
| TV display | `feat: add visitor TV display and refresh` |
| QR integration | `feat: integrate automatic QR and download into TV page` |
| UI simplification and alert | `feat: use light UI and notify on new visitors` |
| Upload input correction | `fix: accept camera or gallery through shared photo selection` |
| Compression and limits | `fix: compress images and respect default PHP upload limits` |
| Database retention | `feat: retain only ten newest visitor images` |
| Tests and documentation | `docs: document architecture assumptions and test evidence` |

## Workflow
Run `git status` and `git log --oneline --reverse` in the actual repository. If it is not initialized, run `git init` once. For each genuine change, stage only relevant files (`git add -p` or `git add <actual-path>`) and run `git commit -m "<meaningful message>"`. Inspect staged content with `git diff --cached` before committing, especially credentials and private visitor data. Keep existing commits intact. Record the actual test evidence and commit hashes as development proceeds.

For the documentation generated here, a genuine commit could be:

```sh
git add README.md ASSUMPTIONS.md AI_LOG.md ARCHITECTURE.md TESTS.md .env.example .gitignore COMMIT_PLAN.md
git diff --cached
git commit -m "docs: record visitor app requirements and verification plan"
```

