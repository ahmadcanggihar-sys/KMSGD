import { contactInfo, homepage, registrationInfo, siteSettings } from './core'
import { activity, announcement, article, staticPage } from './editorial'
import { department, founder, formerLeadership, leadershipMember, leadershipPeriod, specialBody } from './organization'
import { galleryAlbum } from './galleryAlbum'

export const schemaTypes = [
  siteSettings,
  homepage,
  staticPage,
  article,
  announcement,
  activity,
  contactInfo,
  registrationInfo,
  founder,
  leadershipPeriod,
  leadershipMember,
  formerLeadership,
  department,
  specialBody,
  galleryAlbum,
]
