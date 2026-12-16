import { __ } from '@wordpress/i18n';
import { useBlockProps, InspectorControls } from '@wordpress/block-editor';
import { PanelBody, ToggleControl, TextareaControl } from '@wordpress/components';

export default function Edit({ attributes, setAttributes }) {
  const { headers, rows, searchable, sortable, striped, stickyHeader } = attributes;
  const blockProps = useBlockProps({ className: 'bcx-data-table' });

  const csvRows = rows.map((r) => r.join(' | ')).join('\n');

  return (
    <>
      <InspectorControls>
        <PanelBody title={__('Data Table Settings', 'shadcn-blocks')}>
          <ToggleControl label={__('Enable Search Input', 'shadcn-blocks')} checked={searchable} onChange={(val) => setAttributes({ searchable: val })} />
          <ToggleControl label={__('Enable Column Sorting', 'shadcn-blocks')} checked={sortable} onChange={(val) => setAttributes({ sortable: val })} />
          <ToggleControl label={__('Striped Rows', 'shadcn-blocks')} checked={striped} onChange={(val) => setAttributes({ striped: val })} />
          <ToggleControl label={__('Sticky Header', 'shadcn-blocks')} checked={stickyHeader} onChange={(val) => setAttributes({ stickyHeader: val })} />
          <TextareaControl
            label={__('Headers (comma-separated)', 'shadcn-blocks')}
            value={headers.join(', ')}
            onChange={(val) => setAttributes({ headers: val.split(',').map((s) => s.trim()).filter(Boolean) })}
          />
          <TextareaControl
            label={__('Rows (one row per line, pipe-separated "|")', 'shadcn-blocks')}
            rows={6}
            value={csvRows}
            onChange={(val) => setAttributes({
              rows: val.split('\n').filter((l) => l.trim() !== '').map((l) => l.split('|').map((c) => c.trim()))
            })}
          />
        </PanelBody>
      </InspectorControls>
      <div {...blockProps}>
        {searchable && <input type="search" className="bcx-input" style={{ maxWidth: 280, marginBottom: 12 }} placeholder={__('Filter rows...', 'shadcn-blocks')} readOnly />}
        <div className="bcx-table-wrap">
          <table className={`bcx-table${striped ? ' bcx-table--striped' : ''}`}>
            <thead>
              <tr>{headers.map((h, i) => <th key={i}>{h}{sortable ? ' ↕' : ''}</th>)}</tr>
            </thead>
            <tbody>
              {rows.map((r, ri) => (
                <tr key={ri}>{headers.map((_, ci) => <td key={ci}>{r[ci] || ''}</td>)}</tr>
              ))}
            </tbody>
          </table>
        </div>
      </div>
    </>
  );
}
