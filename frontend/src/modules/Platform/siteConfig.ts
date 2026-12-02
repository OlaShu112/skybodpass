/**
 * Public website content that is not editable from the admin portal yet.
 * Contact details come from the existing skybodcarepass.com site.
 * Swap the sign-up URLs for real registration routes once the registration flow is built.
 */
const email = 'info@skybodcarepass.com'
const mail = (subject: string) => `mailto:${email}?subject=${encodeURIComponent(subject)}`

export const site = {
  phone: '+44 7879 060121',
  phoneHref: 'tel:+447879060121',
  email,
  whatsapp: 'https://wa.me/447879060121',
  demoUrl: mail('Book a free demo'),
  carerSignupUrl: mail('Join Skybod Care Pass as a carer'),
  providerSignupUrl: mail('Register my care organisation with Skybod Care Pass'),
  nav: [
    { label: 'Home', href: '/#top' },
    { label: 'For carers', href: '/#carers' },
    { label: 'For providers', href: '/#providers' },
    { label: 'Why Skybod', href: '/#why' },
    { label: 'FAQ', href: '/#faq' },
    { label: 'Contact', href: '/#contact' },
  ],
}
