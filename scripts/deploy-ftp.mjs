import fs from 'node:fs/promises'
import path from 'node:path'
import { Client } from 'basic-ftp'

const root = process.cwd()
const envPath = path.join(root, '.deploy.env')
const dryRun = process.argv.includes('--dry-run')

let envText = ''
try {
  envText = await fs.readFile(envPath, 'utf8')
} catch {
  console.error(`Missing ${envPath}. Copy .deploy.env.example and fill in the Namecheap FTP details.`)
  process.exit(1)
}

const config = Object.fromEntries(
  envText
    .split(/\r?\n/)
    .map((line) => line.trim())
    .filter((line) => line && !line.startsWith('#'))
    .map((line) => {
      const separator = line.indexOf('=')
      return [line.slice(0, separator).trim(), line.slice(separator + 1).trim().replace(/^"|"$/g, '')]
    }),
)

for (const key of ['DEPLOY_FTP_HOST', 'DEPLOY_FTP_USER', 'DEPLOY_FTP_PASSWORD']) {
  if (!config[key]) {
    console.error(`Missing ${key} in .deploy.env`)
    process.exit(1)
  }
}

const remoteRoot = config.DEPLOY_FTP_REMOTE || 'public_html'
const port = Number(config.DEPLOY_FTP_PORT || 21)
const secure = (config.DEPLOY_FTP_SECURE || 'true') !== 'false'

if (dryRun) {
  console.log(`Would upload dist/ to ${config.DEPLOY_FTP_HOST}:${port}/${remoteRoot} (secure=${secure})`)
  process.exit(0)
}

const client = new Client(30_000)
client.ftp.verbose = false
try {
  await client.access({ host: config.DEPLOY_FTP_HOST, port, user: config.DEPLOY_FTP_USER, password: config.DEPLOY_FTP_PASSWORD, secure })
  await client.ensureDir(remoteRoot)
  await client.uploadFromDir(path.join(root, 'dist'))
  console.log(`Uploaded dist/ to ${config.DEPLOY_FTP_HOST}/${remoteRoot}`)
} finally {
  client.close()
}
