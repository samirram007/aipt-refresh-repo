import { useEffect, useState } from 'react';
import { Modal } from '@aipt/shared';

type Operator = '+' | '-' | '×' | '÷' | '%';

function compute(a: number, b: number, op: Operator): number {
  switch (op) {
    case '+':
      return a + b;
    case '-':
      return a - b;
    case '×':
      return a * b;
    case '÷':
      return b === 0 ? NaN : a / b;
    case '%':
      return (a * b) / 100;
    default:
      return b;
  }
}

function formatNumber(value: number): string {
  if (!Number.isFinite(value)) return 'Error';
  const rounded = Number.parseFloat(value.toPrecision(12));
  return String(rounded);
}

export function CalculatorModal({ open, onClose }: { open: boolean; onClose: () => void }) {
  const [display, setDisplay] = useState('0');
  const [accumulator, setAccumulator] = useState<number | null>(null);
  const [operator, setOperator] = useState<Operator | null>(null);
  const [waiting, setWaiting] = useState(false);
  const [expression, setExpression] = useState('');

  function reset() {
    setDisplay('0');
    setAccumulator(null);
    setOperator(null);
    setWaiting(false);
    setExpression('');
  }

  function inputDigit(digit: string) {
    if (display === 'Error') {
      reset();
      setDisplay(digit);
      return;
    }
    if (waiting) {
      setDisplay(digit === '.' ? '0.' : digit);
      setWaiting(false);
      return;
    }
    if (digit === '.') {
      if (display.includes('.')) return;
      setDisplay(`${display}.`);
      return;
    }
    if (display === '0') {
      setDisplay(digit);
      return;
    }
    if (display.replace('-', '').length >= 14) return;
    setDisplay(`${display}${digit}`);
  }

  function chooseOperator(next: Operator) {
    if (display === 'Error') return;
    const value = Number(display);

    if (accumulator !== null && operator && !waiting) {
      const result = compute(accumulator, value, operator);
      setAccumulator(result);
      setDisplay(formatNumber(result));
      setExpression(`${formatNumber(result)} ${next}`);
    } else {
      setAccumulator(value);
      setExpression(`${formatNumber(value)} ${next}`);
    }

    setOperator(next);
    setWaiting(true);
  }

  function equals() {
    if (display === 'Error' || accumulator === null || !operator) return;
    const value = Number(display);
    const result = compute(accumulator, value, operator);
    setExpression(`${formatNumber(accumulator)} ${operator} ${formatNumber(value)} =`);
    setDisplay(formatNumber(result));
    setAccumulator(null);
    setOperator(null);
    setWaiting(true);
  }

  function toggleSign() {
    if (display === 'Error' || display === '0') return;
    setDisplay(display.startsWith('-') ? display.slice(1) : `-${display}`);
  }

  function backspace() {
    if (display === 'Error' || waiting) return;
    setDisplay(display.length <= 1 || (display.length === 2 && display.startsWith('-')) ? '0' : display.slice(0, -1));
  }

  useEffect(() => {
    if (!open) return;

    const onKeyDown = (event: KeyboardEvent) => {
      const key = event.key;
      if (/^[0-9]$/.test(key)) {
        event.preventDefault();
        inputDigit(key);
      } else if (key === '.') {
        event.preventDefault();
        inputDigit('.');
      } else if (key === '+' || key === '-') {
        event.preventDefault();
        chooseOperator(key as Operator);
      } else if (key === '*' || key === 'x' || key === 'X') {
        event.preventDefault();
        chooseOperator('×');
      } else if (key === '/') {
        event.preventDefault();
        chooseOperator('÷');
      } else if (key === '%') {
        event.preventDefault();
        chooseOperator('%');
      } else if (key === 'Enter' || key === '=') {
        event.preventDefault();
        equals();
      } else if (key === 'Backspace') {
        event.preventDefault();
        backspace();
      } else if (key === 'Escape') {
        event.preventDefault();
        onClose();
      } else if (key === 'Delete' || key.toLowerCase() === 'c') {
        event.preventDefault();
        reset();
      }
    };

    window.addEventListener('keydown', onKeyDown);
    return () => window.removeEventListener('keydown', onKeyDown);
  });

  const buttonStyle = (variant: 'default' | 'operator' | 'action' | 'equals') => ({
    padding: '0.85rem',
    borderRadius: '10px',
    border: '1px solid var(--border)',
    background:
      variant === 'equals'
        ? 'var(--primary)'
        : variant === 'operator'
          ? 'var(--accent)'
          : variant === 'action'
            ? 'var(--muted)'
            : 'var(--background)',
    color: variant === 'equals' ? 'var(--primary-foreground)' : 'var(--foreground)',
    fontSize: '1rem',
    fontWeight: 600,
    cursor: 'pointer',
    transition: 'filter 120ms ease',
  });

  return (
    <Modal isOpen={open} onClose={onClose} title="Calculator" description="Use the buttons or your keyboard. Press Esc to close." showCancel>
      <div className="rounded-xl border border-border bg-background p-4">
        <div className="min-h-5 text-right text-xs text-muted-foreground">{expression || '\u00A0'}</div>
        <div className="mt-1 overflow-hidden text-right text-3xl font-semibold tabular-nums text-foreground">
          {display}
        </div>
      </div>

      <div className="grid grid-cols-4 gap-2">
        <button type="button" style={buttonStyle('action')} onClick={reset}>AC</button>
        <button type="button" style={buttonStyle('action')} onClick={backspace}>⌫</button>
        <button type="button" style={buttonStyle('action')} onClick={toggleSign}>±</button>
        <button type="button" style={buttonStyle('operator')} onClick={() => chooseOperator('%')}>%</button>

        <button type="button" style={buttonStyle('default')} onClick={() => inputDigit('7')}>7</button>
        <button type="button" style={buttonStyle('default')} onClick={() => inputDigit('8')}>8</button>
        <button type="button" style={buttonStyle('default')} onClick={() => inputDigit('9')}>9</button>
        <button type="button" style={buttonStyle('operator')} onClick={() => chooseOperator('÷')}>÷</button>

        <button type="button" style={buttonStyle('default')} onClick={() => inputDigit('4')}>4</button>
        <button type="button" style={buttonStyle('default')} onClick={() => inputDigit('5')}>5</button>
        <button type="button" style={buttonStyle('default')} onClick={() => inputDigit('6')}>6</button>
        <button type="button" style={buttonStyle('operator')} onClick={() => chooseOperator('×')}>×</button>

        <button type="button" style={buttonStyle('default')} onClick={() => inputDigit('1')}>1</button>
        <button type="button" style={buttonStyle('default')} onClick={() => inputDigit('2')}>2</button>
        <button type="button" style={buttonStyle('default')} onClick={() => inputDigit('3')}>3</button>
        <button type="button" style={buttonStyle('operator')} onClick={() => chooseOperator('-')}>−</button>

        <button type="button" style={{ ...buttonStyle('default'), gridColumn: 'span 2' }} onClick={() => inputDigit('0')}>0</button>
        <button type="button" style={buttonStyle('default')} onClick={() => inputDigit('.')}>.</button>
        <button type="button" style={buttonStyle('operator')} onClick={() => chooseOperator('+')}>+</button>

        <button type="button" style={{ ...buttonStyle('equals'), gridColumn: 'span 4' }} onClick={equals}>
          =
        </button>
      </div>
    </Modal>
  );
}
