# 🏗 Phase 1 – Governance Files for PHP + Vue To‑Do POC

These are the base governance and template files to set up in your GitHub repository.

## Included Files
| File | Purpose |
|------|----------|
| `.gitignore` | Exclude build and IDE artifacts |
| `.gitattributes` | Normalize line endings |
| `CODEOWNERS` | Define default reviewers by path |
| `.github/ISSUE_TEMPLATE/bug.md` | Template for bug reports |
| `.github/ISSUE_TEMPLATE/feature.md` | Template for feature requests |
| `.github/PULL_REQUEST_TEMPLATE.md` | PR checklist and structure |

## Setup Steps
1. Copy these files into your repo root.  
2. Commit and push to `develop`.  
3. Enable **Branch Protection** under Settings → Branches.  
4. Require PR reviews and status checks (e.g., `CI Build & Test`, `CodeQL`).

After this, proceed to **Phase 2 – Application Setup**.
