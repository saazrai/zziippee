/**
 * v1 tokenizer: trim, collapse spaces, split on whitespace. No quotes.
 */
export function tokenize(line: string): { verb: string; tokens: string[]; raw: string } {
  const raw = line.trim().replace(/\s+/g, ' ');
  if (!raw) {
    return { verb: '', tokens: [], raw: line };
  }
  const tokens = raw.split(' ');
  const verb = (tokens[0] ?? '').toLowerCase();
  return { verb, tokens, raw };
}
