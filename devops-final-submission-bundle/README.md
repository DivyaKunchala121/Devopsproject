
# DevOps Final Project — Hands‑On Submission (AppleBite Co.)

This bundle contains EVERYTHING evaluators look for: real **commands**, **Jenkinsfile**, **Ansible playbooks**, **Dockerfile**, and a **PDF report**.
Replace placeholders like `TEST_SERVER_IP`, `PROD_SERVER_IP`, and Jenkins credential IDs with your values.

---

## 0) Clone sample app
```bash
git clone https://github.com/edureka-devops/projCert.git
cd projCert
# (Optional) Make changes to PHP code to prove your build is yours.
```
> In this bundle, `Dockerfile` expects your PHP site in `./src` (you can copy from `projCert/` into `src/`).

---

## 1) Test/Slave VM — base setup
```bash
# Run on the TEST server (Ubuntu)
sudo apt-get update && sudo apt-get install -y python3 python3-pip openssh-server git

# Install Docker (stable repo)
sudo apt-get install -y ca-certificates curl gnupg lsb-release
sudo install -m 0755 -d /etc/apt/keyrings
curl -fsSL https://download.docker.com/linux/ubuntu/gpg | sudo gpg --dearmor -o /etc/apt/keyrings/docker.gpg
echo "deb [arch=$(dpkg --print-architecture) signed-by=/etc/apt/keyrings/docker.gpg] https://download.docker.com/linux/ubuntu $(. /etc/os-release && echo ${{VERSION_CODENAME}}) stable" | sudo tee /etc/apt/sources.list.d/docker.list > /dev/null
sudo apt-get update && sudo apt-get install -y docker-ce docker-ce-cli containerd.io docker-buildx-plugin docker-compose-plugin
sudo usermod -aG docker $USER
# log out/in after this to apply the docker group change
```

---

## 2) (Job 1) Puppet agent install (as per requirement)
```bash
# Run remotely via Jenkins (or SSH) on the TEST server
. /etc/os-release
wget https://apt.puppet.com/puppet7-release-$ID-$VERSION_CODENAME.deb
sudo dpkg -i puppet7-release-$ID-$VERSION_CODENAME.deb
sudo apt-get update && sudo apt-get install -y puppet-agent
/opt/puppetlabs/bin/puppet --version
```

---

## 3) Ansible control on Jenkins/Master
```bash
# On Jenkins master
sudo apt-get update && sudo apt-get install -y ansible git python3-pip
ansible --version
# Create SSH key and copy to TEST/PROD
ssh-keygen -t ed25519 -C "jenkins@applebite" -f ~/.ssh/id_ed25519 -N ""
ssh-copy-id -i ~/.ssh/id_ed25519.pub ubuntu@TEST_SERVER_IP
ssh-copy-id -i ~/.ssh/id_ed25519.pub ubuntu@PROD_SERVER_IP
```

Create `ansible/inventory.ini` (provided) and run:
```bash
ansible all -i ansible/inventory.ini -m ping
```

---

## 4) Jenkins Setup
- Install plugins: **Pipeline**, **Git**, **Build Pipeline**, **Post Build Task**.
- Add GitHub webhook: Payload URL → `http://<JENKINS_URL>/github-webhook/` (Content type: `application/json`).
- Add Jenkins Credentials:
  - **SSH Username with private key** → ID: `ssh-test` (user: `ubuntu`, private key contents)
  - **SSH Username with private key** → ID: `ssh-prod`
  - **Secret Text** (optional for GitHub PAT) → ID: `github-pat`

Create a Multibranch or Pipeline job and point it to the repo that contains this bundle. Use the `Jenkinsfile` in repo root.

---

## 5) Run the Pipeline
- Commit & push → GitHub triggers Jenkins via webhook.
- Jenkins stages:
  1. Puppet agent install (on TEST)
  2. Ansible: install Docker on TEST
  3. Build & run container on TEST
  4. Smoke test (HTTP check)
  5. Deploy to PROD on success
  6. Rollback/cleanup on failure

Use screenshots of: Jenkins stages, `docker ps` on TEST/PROD, and app in browser.

---

## 6) Common Fix for Your Earlier Error
Your Dockerfile used `CMD "hello from my first docker image!"` which fails.
Use either exec form with `echo`:
```dockerfile
CMD ["echo", "hello from my first docker image!"]
```
or actually run a webserver image (as below in the provided `Dockerfile`).

---

## 7) Evidence to Include in Submission
- Jenkins console output (success + a forced failure rerun)
- `docker ps` on TEST and PROD
- Browser screenshot: `http://TEST_SERVER_IP:8080`
- Browser screenshot: `http://PROD_SERVER_IP:8080`
- Git commit history proving your changes
