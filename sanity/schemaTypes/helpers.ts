import { defineField } from 'sanity'

export const statusField = defineField({ name: 'status', title: 'Status publikasi', type: 'string', options: { list: [{ title: 'Draft', value: 'draft' }, { title: 'Published', value: 'published' }], layout: 'radio' }, initialValue: 'draft', validation: (rule) => rule.required() })
export const orderField = defineField({ name: 'displayOrder', title: 'Urutan tampil', type: 'number', initialValue: 0, validation: (rule) => rule.required().integer().min(0) })
export const imageField = (name: string, title: string) => defineField({ name, title, type: 'image', options: { hotspot: true }, fields: [defineField({ name: 'alt', title: 'Alt text', type: 'string', validation: (rule) => rule.required().max(160) }), defineField({ name: 'caption', title: 'Caption', type: 'string' }), defineField({ name: 'photographer', title: 'Kredit fotografer', type: 'string' })] })
export const socialLinksField = defineField({ name: 'socialLinks', title: 'Tautan sosial', type: 'array', of: [{ type: 'object', fields: [defineField({ name: 'label', title: 'Label', type: 'string', validation: (rule) => rule.required() }), defineField({ name: 'url', title: 'URL', type: 'url', validation: (rule) => rule.required() })] }] })
export const publishedAtField = defineField({ name: 'publishedAt', title: 'Tanggal publikasi', type: 'datetime' })
