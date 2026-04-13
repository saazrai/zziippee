/**
 * Client-side validation for PBQ diagram `text_input` when `input_validation` is set.
 * Keep rules aligned with `App\Services\PbqTextInputValidator` on the server.
 */

export type PbqInputValidationRule = 'ipv4' | 'ipv6' | 'ipv4_or_ipv6';

export function isValidIpv4(s: string): boolean {
  const t = s.trim();
  const parts = t.split('.');
  if (parts.length !== 4) return false;
  return parts.every((p) => {
    if (!/^\d{1,3}$/.test(p)) return false;
    const n = Number(p);
    return n >= 0 && n <= 255 && String(n) === p;
  });
}

/** Uses URL parsing for bracketed IPv6 (matches typical browser / Laravel filter_var behaviour). */
export function isValidIpv6(s: string): boolean {
  let inner = s.trim();
  if (inner.startsWith('[') && inner.endsWith(']')) {
    inner = inner.slice(1, -1);
  }
  if (!inner.includes(':') || inner.split('::').length > 2) return false;
  try {
    // eslint-disable-next-line no-new -- URL throws on invalid host
    new URL(`http://[${inner}]/`);
    return true;
  } catch {
    return false;
  }
}

export function isValidByRule(value: string, rule: PbqInputValidationRule): boolean {
  const t = value.trim();
  if (t === '') return true;
  if (rule === 'ipv4') return isValidIpv4(t);
  if (rule === 'ipv6') return isValidIpv6(t);
  return isValidIpv4(t) || isValidIpv6(t);
}

export function messageForRule(rule: PbqInputValidationRule): string {
  if (rule === 'ipv4') return 'Invalid IPv4.';
  if (rule === 'ipv6') return 'Invalid IPv6.';
  return 'Invalid IP address.';
}

export function validatePbqTextInput(
  value: string,
  rule: PbqInputValidationRule | undefined,
): string | null {
  if (!rule) return null;
  if (value.trim() === '') return null;
  return isValidByRule(value, rule) ? null : messageForRule(rule);
}
