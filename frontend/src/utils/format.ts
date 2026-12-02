/** Format an amount in pence/pounds for display. Amounts are stored as integers (pence) server-side. */
export const formatGBP = (pence: number) =>
  new Intl.NumberFormat('en-GB', { style: 'currency', currency: 'GBP' }).format(pence / 100)
