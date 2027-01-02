import { useEffect, useState } from 'react';
import { Modal, toast } from '@aipt/shared';
import { CheckIcon } from '@aipt/shared/ui/icons';
import {
  BACKGROUND_PRESETS,
  backgroundToCss,
  getSavedBackground,
  isPresetBackground,
  setAppBackground,
} from '@/lib/background';

interface ChangeBackgroundModalProps {
  isOpen: boolean;
  onClose: () => void;
}

type BackgroundMode = 'preset' | 'color' | 'image';

function getMode(value: string): BackgroundMode {
  if (!value) return 'preset';
  if (value.startsWith('#')) return 'color';
  if (value.startsWith('url(')) return 'image';
  return 'preset';
}

export function ChangeBackgroundModal({ isOpen, onClose }: ChangeBackgroundModalProps) {
  const [mode, setMode] = useState<BackgroundMode>('preset');
  const [presetId, setPresetId] = useState('default');
  const [color, setColor] = useState('#0f172a');
  const [imageUrl, setImageUrl] = useState('');

  useEffect(() => {
    if (!isOpen) return;
    const saved = getSavedBackground();
    setMode(getMode(saved));
    if (!saved) {
      setPresetId('default');
      return;
    }
    if (saved.startsWith('#')) {
      setColor(saved);
      return;
    }
    const imageMatch = saved.match(/^url\((['"]?)(.*)\1\)$/);
    if (imageMatch?.[2]) {
      setImageUrl(imageMatch[2]);
      return;
    }
    const preset = BACKGROUND_PRESETS.find((item) => item.value === saved);
    setPresetId(preset?.id ?? 'default');
  }, [isOpen]);

  if (!isOpen) return null;

  const resolveValue = (): string => {
    if (mode === 'color') return color;
    if (mode === 'image') {
      const url = imageUrl.trim();
      if (!url) return '';
      return `url("${url.replace(/"/g, '\\"')}")`;
    }
    return BACKGROUND_PRESETS.find((item) => item.id === presetId)?.value ?? '';
  };

  const handleApply = () => {
    if (mode === 'image') {
      const url = imageUrl.trim();
      if (url && !/^https?:\/\//i.test(url) && !url.startsWith('/')) {
        toast.error('Invalid image URL', 'Use a full http(s) URL or an image path that starts with /.');
        return;
      }
    }
    const value = resolveValue();
    setAppBackground(value);
    toast.success('Background updated', 'Your workspace background is saved on this device.');
    onClose();
  };

  const handleReset = () => {
    setMode('preset');
    setPresetId('default');
    setColor('#0f172a');
    setImageUrl('');
    setAppBackground('');
    toast.success('Background reset');
    onClose();
  };

  const previewStyle = backgroundToCss(resolveValue());
  const selectedPreset = mode === 'preset' ? presetId : '';
  const saved = getSavedBackground();
  const savedIsPreset = isPresetBackground(saved);

  return (
    <Modal
      isOpen={isOpen}
      onClose={onClose}
      title="Change background"
      description="Choose a workspace background. The setting is stored on this device."
    >
      <div style={{ display: 'flex', flexDirection: 'column', gap: '1rem' }}>
        <div
          style={{
            height: 130,
            borderRadius: 12,
            border: '1px solid var(--border, #e5e7eb)',
            background: 'var(--background, #fff)',
            padding: 12,
            position: 'relative',
            overflow: 'hidden',
          }}
        >
          <div
            style={{
              ...previewStyle,
              position: 'absolute',
              inset: 0,
              opacity: 0.92,
            }}
          />
          <div
            style={{
              position: 'relative',
              zIndex: 1,
              height: '100%',
              display: 'flex',
              alignItems: 'flex-end',
              justifyContent: 'space-between',
              gap: 8,
            }}
          >
            <span
              style={{
                background: 'var(--card, #fff)',
                color: 'var(--foreground, #111827)',
                border: '1px solid var(--border, #e5e7eb)',
                borderRadius: 8,
                padding: '0.35rem 0.6rem',
                fontSize: '0.78rem',
                fontWeight: 600,
              }}
            >
              Workspace preview
            </span>
            {!saved ? (
              <span
                style={{
                  background: 'var(--card, #fff)',
                  color: 'var(--muted-foreground, #6b7280)',
                  borderRadius: 8,
                  padding: '0.3rem 0.55rem',
                  fontSize: '0.72rem',
                }}
              >
                Default theme background
              </span>
            ) : null}
          </div>
        </div>

        <div style={{ display: 'flex', gap: '0.4rem', flexWrap: 'wrap' }}>
          {(['preset', 'color', 'image'] as BackgroundMode[]).map((item) => (
            <button
              key={item}
              type="button"
              onClick={() => setMode(item)}
              aria-pressed={mode === item}
              style={mode === item ? tabActive : tab}
            >
              {item === 'preset' ? 'Presets' : item === 'color' ? 'Solid color' : 'Image URL'}
            </button>
          ))}
        </div>

        {mode === 'preset' ? (
          <div style={{ display: 'grid', gridTemplateColumns: 'repeat(auto-fit, minmax(110px, 1fr))', gap: '0.6rem' }}>
            {BACKGROUND_PRESETS.map((preset) => {
              const active = selectedPreset === preset.id;
              return (
                <button
                  key={preset.id}
                  type="button"
                  onClick={() => setPresetId(preset.id)}
                  aria-pressed={active}
                  style={{
                    border: active ? '2px solid var(--primary, #1a237e)' : '1px solid var(--border, #e5e7eb)',
                    borderRadius: 10,
                    padding: 4,
                    background: 'var(--card, #fff)',
                    cursor: 'pointer',
                    textAlign: 'left',
                  }}
                >
                  <span
                    style={{
                      display: 'flex',
                      alignItems: 'center',
                      justifyContent: 'center',
                      height: 52,
                      borderRadius: 7,
                      background: preset.preview,
                      border: '1px solid var(--border, #e5e7eb)',
                      color: 'var(--foreground, #111827)',
                    }}
                  >
                    {active ? <CheckIcon className="size-4" /> : null}
                  </span>
                  <span
                    style={{
                      display: 'block',
                      padding: '0.35rem 0.25rem 0.15rem',
                      fontSize: '0.75rem',
                      fontWeight: 600,
                      color: 'var(--foreground, #111827)',
                    }}
                  >
                    {preset.label}
                  </span>
                </button>
              );
            })}
          </div>
        ) : null}

        {mode === 'color' ? (
          <label style={{ display: 'flex', flexDirection: 'column', gap: '0.35rem', fontSize: '0.85rem' }}>
            Background color
            <div style={{ display: 'flex', gap: '0.5rem', alignItems: 'center' }}>
              <input
                type="color"
                value={color}
                onChange={(event) => setColor(event.target.value)}
                style={{ width: 48, height: 38, padding: 2, border: '1px solid var(--border, #e5e7eb)', borderRadius: 8, background: 'var(--background, #fff)', cursor: 'pointer' }}
              />
              <input
                value={color}
                onChange={(event) => {
                  const next = event.target.value;
                  if (/^#[0-9a-fA-F]{0,6}$/.test(next)) setColor(next.length === 7 ? next : '#0f172a');
                }}
                placeholder="#0f172a"
                style={fieldStyle}
              />
            </div>
          </label>
        ) : null}

        {mode === 'image' ? (
          <label style={{ display: 'flex', flexDirection: 'column', gap: '0.35rem', fontSize: '0.85rem' }}>
            Image URL
            <input
              type="url"
              value={imageUrl}
              onChange={(event) => setImageUrl(event.target.value)}
              placeholder="https://example.com/background.jpg"
              style={fieldStyle}
            />
            <span style={{ fontSize: '0.72rem', color: 'var(--muted-foreground, #6b7280)' }}>
              Use a direct image link or a local path such as /backgrounds/office.jpg.
            </span>
          </label>
        ) : null}

        <div style={{ display: 'flex', justifyContent: 'space-between', gap: '0.5rem', flexWrap: 'wrap' }}>
          <button
            type="button"
            onClick={handleReset}
            disabled={!saved && savedIsPreset}
            style={secondaryButton}
          >
            Reset to default
          </button>
          <div style={{ display: 'flex', gap: '0.5rem' }}>
            <button type="button" onClick={onClose} style={secondaryButton}>
              Cancel
            </button>
            <button type="button" onClick={handleApply} style={primaryButton}>
              Apply background
            </button>
          </div>
        </div>
      </div>
    </Modal>
  );
}

const fieldStyle = {
  flex: 1,
  minWidth: 0,
  padding: '0.5rem 0.65rem',
  border: '1px solid var(--border, #d1d5db)',
  borderRadius: 8,
  background: 'var(--background, #fff)',
  color: 'var(--foreground, #111827)',
  fontSize: '0.85rem',
} as const;

const primaryButton = {
  padding: '0.5rem 0.9rem',
  background: 'var(--primary, #1a237e)',
  color: 'var(--primary-foreground, #fff)',
  border: 'none',
  borderRadius: 8,
  cursor: 'pointer',
  fontSize: '0.85rem',
  fontWeight: 600,
} as const;

const secondaryButton = {
  padding: '0.5rem 0.9rem',
  background: 'var(--background, #fff)',
  color: 'var(--foreground, #111827)',
  border: '1px solid var(--border, #d1d5db)',
  borderRadius: 8,
  cursor: 'pointer',
  fontSize: '0.85rem',
} as const;

const tab = {
  padding: '0.4rem 0.7rem',
  border: '1px solid var(--border, #d1d5db)',
  borderRadius: 8,
  background: 'var(--background, #fff)',
  color: 'var(--foreground, #111827)',
  cursor: 'pointer',
  fontSize: '0.8rem',
} as const;

const tabActive = {
  ...tab,
  background: 'var(--primary, #1a237e)',
  borderColor: 'var(--primary, #1a237e)',
  color: 'var(--primary-foreground, #fff)',
  fontWeight: 600,
} as const;
