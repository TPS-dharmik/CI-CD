# Git & GitHub — Learning Handbook

A practical Windows / VS Code reference for Git, multiple GitHub accounts, collaboration and CI/CD.

## 1. Git fundamentals

Git tracks local changes; GitHub hosts remote repositories. A branch isolates work, a commit records changes, and a pull request proposes merging changes.

```powershell
git --version
git status
git add .
git commit -m "Describe changes"
git log --oneline
git remote -v
git fetch origin
```
Review `git status` before staging everything. To undo a published commit safely, use `git revert <commit-id>` rather than rewriting shared history.

## 2. Branches and remote repositories

```powershell
git switch main
git pull origin main
git switch -c feature/example
git push -u origin feature/example
git branch -a
```
Use `git remote set-url origin <repository-url>` to reconnect an existing local repository. Resolve unmerged files before pulling again.

## 3. Public and private repositories

GitHub repository → Settings → General → Danger Zone → Change repository visibility → Make private. Administrator access is required. Local files and history remain unchanged; public access and some features may change.

```powershell
gh repo edit --visibility private --accept-visibility-change-consequences
gh repo view --json visibility
```

## 4. Profile customization and language detection

Create a public repository named exactly like your GitHub username and initialize `README.md`. Add your introduction, skills, projects and optional badges. Third-party statistics widgets may be unavailable.

The Hack language label is a programming-language classification, not evidence of hacking. If PHP files are misclassified, add this to `.gitattributes` and commit it:

```gitattributes
*.php linguist-language=PHP
```

## 5. Multiple GitHub accounts using SSH

![Two accounts connected to one repository](images/accounts.png)

Example accounts: `TPS-dharmik` (work) and `Dharmikk2001` (personal).

Check existing configuration first:

```powershell
Get-ChildItem "$HOME\.ssh" -Force
gh auth status
```
Do not delete existing keys unless you have confirmed they are no longer needed. Back up securely if resetting; removing keys may disconnect other services. Revoke obsolete public keys in the appropriate GitHub account settings.

Generate separate keys:

```powershell
New-Item -ItemType Directory -Force "$HOME\.ssh"
ssh-keygen -t ed25519 -C "TPS-dharmik" -f "$HOME\.ssh\github_work"
ssh-keygen -t ed25519 -C "Dharmikk2001" -f "$HOME\.ssh\github_personal"
```
Use a passphrase where practical. Never share private keys. Copy each public key separately and add it to the corresponding account at https://github.com/settings/ssh/new.

```powershell
Get-Content "$HOME\.ssh\github_work.pub" | Set-Clipboard
# Add work key to work account before copying the next key.
Get-Content "$HOME\.ssh\github_personal.pub" | Set-Clipboard
```
Create or edit `$HOME\.ssh\config` (no extension), preserving unrelated existing entries:

```sshconfig
Host github-work
    HostName github.com
    User git
    IdentityFile ~/.ssh/github_work
    IdentitiesOnly yes

Host github-personal
    HostName github.com
    User git
    IdentityFile ~/.ssh/github_personal
    IdentitiesOnly yes
```
Test both connections:

```powershell
ssh -T git@github-work
ssh -T git@github-personal
```
Expected: GitHub greets the corresponding username and says it does not provide shell access. Verify GitHub's official host fingerprint before accepting a new host.

### Troubleshooting

If SSH cannot resolve `github-work`, check for `config.txt` instead of `config`.

![Illustrated SSH filename troubleshooting](images/ssh.png)

```powershell
Rename-Item "$HOME\.ssh\config.txt" -NewName "config"
ssh -G github-work | Select-String "^hostname "
```
Rename only if the incorrect filename exists and the correct one does not. Expected hostname: `github.com`.

## 6. GitHub CLI and commit identity

```powershell
gh auth login
gh auth status
gh auth switch --user TPS-dharmik
gh auth switch --user Dharmikk2001
```
CLI login, SSH authentication and commit authorship are separate. Set the author for the current repository using a verified email:

```powershell
git config --local user.name "Dharmikk2001"
git config --local user.email "YOUR_VERIFIED_EMAIL"
```

## 7. Connect both accounts to one repository

In the owner account, open repository Settings → Collaborators → Add people. Invite the second account and accept the invitation from that account.

Example repository name: `CI-CD` (replace with the actual name).

```powershell
git remote set-url origin git@github-work:TPS-dharmik/CI-CD.git
git remote add personal git@github-personal:TPS-dharmik/CI-CD.git
git remote -v
git ls-remote origin
git ls-remote personal
```
Both remotes point to the same repository using different SSH identities. `ls-remote` tests read access, not write permission.

## 8. Pull requests and collaboration

![Collaboration workflow](images/collaboration.png)

```powershell
git switch main
git pull origin main
git switch -c feature/collaboration-test
Set-Content collaboration-test.txt "Testing collaboration"
git add collaboration-test.txt
git commit -m "Add collaboration test file"
git push -u personal feature/collaboration-test
```
Use a practice repository. On GitHub, create a pull request from the feature branch to the intended target branch. Switch to the owner account, review Files changed, approve if appropriate, and merge. Update the local target branch afterward. In the staged workflow, target `dev` first.

## 9. Protect only the main branch

![Branch permission model](images/protection.png)

Repository Settings → Rules → Rulesets → New branch ruleset.

- Name: Main Branch Protection; enforcement: Active.
- Target: `main` only; leave `dev` and `stage` unrestricted by this ruleset.
- Add repository admin to bypass list, with pull-request-only bypass where available.
- Enable Restrict updates, Restrict deletions, Require a pull request before merging, and Block force pushes.
- Keep other developers out of administrator and bypass roles.

Restrict updates is essential: approval alone does not prevent a collaborator from merging. Test with the non-admin account and then the owner account. For checks that must apply even to admins, configure a separate ruleset without their bypass. Private repositories generally require an eligible paid GitHub plan for enforcement. Branch protection does not hide main from collaborators.

## 10. CI/CD and GitHub Actions

CI validates changes automatically; CD delivers or deploys validated changes. Workflow files live under `.github/workflows/`.

Example `.github/workflows/validate.yml`:

```yaml
name: Validate files
on: [push, pull_request]
jobs:
  validate-file:
    runs-on: ubuntu-latest
    steps:
      - name: Checkout code
        uses: actions/checkout@v4
      - name: Validate HTML file exists
        run: test -f index.html
      - name: Validate JavaScript file exists
        run: test -f script.js
```
This checks file existence only, not syntax or quality. Adjust paths to your project. YAML indentation matters. Open the Actions tab to inspect runs; multiple workflows can run for the same push if their triggers match.

## 11. DEV → STAGE → MAIN deployment

![Deployment flow](images/deployment.png)

Use feature branches for changes, merge into `dev` for integration, promote to `stage` for testing, and finally merge into `main` for production. Netlify branch deployments can provide separate preview URLs; actual URLs and settings depend on project configuration. Protecting main does not itself enforce the source branch sequence; additional validation is needed.

## Learning checklist

- [ ] Git commands and branch management
- [ ] Public/private repository settings
- [ ] Profile README customization
- [ ] SSH keys and alias troubleshooting
- [ ] Multiple account authentication
- [ ] Collaborator access and multiple remotes
- [ ] Pull requests and code review
- [ ] Main branch protection
- [ ] GitHub Actions validation
- [ ] DEV → STAGE → MAIN deployment

## References

- [GitHub documentation](https://docs.github.com/)
- [Git documentation](https://git-scm.com/docs)
- [GitHub CLI manual](https://cli.github.com/manual/)
- [Netlify documentation](https://docs.netlify.com/)

The diagrams are original instructional illustrations, not live GitHub screenshots. Commands and examples are learning references, not a verification of your current repository settings.
