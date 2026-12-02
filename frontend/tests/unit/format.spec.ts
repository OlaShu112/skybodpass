import { describe, expect, it } from 'vitest'
import { formatGBP } from '@/utils/format'

describe('formatGBP', () => {
  it('formats pence as pounds', () => expect(formatGBP(12550)).toBe('£125.50'))
})
