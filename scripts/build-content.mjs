import fs from 'node:fs/promises'
import path from 'node:path'

const root = process.cwd()
const fallbackPath = path.join(root, 'resources/js/content-fallback.json')
const outputPath = path.join(root, 'resources/js/generated-content.json')

const fallback = JSON.parse(await fs.readFile(fallbackPath, 'utf8'))

await fs.writeFile(outputPath, `${JSON.stringify(fallback, null, 2)}\n`)
console.log('Static fallback content written; live content is loaded from /api/v1/site')
