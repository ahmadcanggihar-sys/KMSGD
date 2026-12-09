# GitHub Release Preparation

## Current state

The repository has no commits, no remote and no pushed files. All current files are uncommitted local release candidates.

## Required authorization

1. Confirm the GitHub owner and exact private repository name.
2. Create the empty private repository without adding unrelated starter files.
3. Authenticate using GitHub CLI or the account's normal browser/MFA flow. Do not paste credentials into chat.
4. Configure `main` as the production branch and require the CI workflow before merging.

## First release

After the repository target is approved:

```powershell
$git = "C:\Program Files\Git\cmd\git.exe"
& $git remote add origin <APPROVED_PRIVATE_REPOSITORY_URL>
& $git add .
& $git diff --cached --check
& $git status --short
& $git commit -m "Create KMSGD public website and Sanity Studio"
& $git push -u origin main
```

Review the staged list. Do not include `.env`, `sanity/.env`, `node_modules`, `dist`, build caches, private keys or Sanity tokens.

## GitHub Actions

`.github/workflows/frontend.yml` checks the Vite public site and Sanity Studio. Cloudflare Pages should connect directly to this private repository; no VPS deployment workflow remains.
