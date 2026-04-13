import { describe, expect, it } from 'vitest';

import { createExecutionContext, resolveTerminalLine } from '@/terminal';
import type { PBQTerminalContent } from '@/types/pbq';

import cysa1 from '../../../public/data/CYSA1.json';

function cysaTerminal(): PBQTerminalContent {
  const z = cysa1.zoomable_images[0];
  if (!z || typeof z.content !== 'object' || z.content.type !== 'terminal') {
    throw new Error('CYSA1.json: expected first zoomable terminal content');
  }
  return z.content as PBQTerminalContent;
}

describe('terminal golden (CYSA1)', () => {
  const ctx = () => createExecutionContext(cysaTerminal());

  it('ping candymancarl.local — builtin ping (legacy does not match)', () => {
    const out = resolveTerminalLine('ping candymancarl.local', ctx());
    expect(out.kind).toBe('output');
    if (out.kind !== 'output') return;
    const text = out.result.lines.join('\n');
    expect(text).toContain('PING candymancarl.local (192.168.1.20)');
    expect(text).toContain('4 packets transmitted, 4 received');
    expect(out.result.isError).toBe(false);
  });

  it('nmap candymancarl.local — legacy JSON wins over builtin stub', () => {
    const out = resolveTerminalLine('nmap candymancarl.local', ctx());
    expect(out.kind).toBe('output');
    if (out.kind !== 'output') return;
    const text = out.result.lines.join('\n');
    expect(text).toContain('21/tcp    open  ftp');
    expect(text).not.toContain('22/tcp   open  ssh');
    expect(out.result.isError).toBe(false);
  });

  it('ifconfig', () => {
    const out = resolveTerminalLine('ifconfig', ctx());
    expect(out.kind).toBe('output');
    if (out.kind !== 'output') return;
    expect(out.result.lines.join('\n')).toContain('eth0:');
    expect(out.result.isError).toBe(false);
  });

  it('unknowncmd — custom commandNotFound template', () => {
    const out = resolveTerminalLine('unknowncmd', ctx());
    expect(out.kind).toBe('output');
    if (out.kind !== 'output') return;
    expect(out.result.lines[0]).toBe(
      'bash: unknowncmd: command not found. Type help for allowed commands.',
    );
    expect(out.result.isError).toBe(true);
  });

  it('clear', () => {
    const out = resolveTerminalLine('clear', ctx());
    expect(out.kind).toBe('clear');
  });

  it('help — legacy pattern matches first', () => {
    const out = resolveTerminalLine('help', ctx());
    expect(out.kind).toBe('output');
    if (out.kind !== 'output') return;
    const text = out.result.lines.join('\n');
    expect(text).toContain('Available commands:');
    expect(text).toContain('nmap <hostname>');
    expect(out.result.isError).toBe(false);
  });
});
