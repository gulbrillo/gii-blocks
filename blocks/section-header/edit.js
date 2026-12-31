import { __ } from '@wordpress/i18n';
import { RichText, useBlockProps } from '@wordpress/block-editor';

const Edit = ({ attributes, setAttributes }) => (
    <div {...useBlockProps({ className: 'gii-section' })}>
        <div className="gii-section__bar">
            <RichText
                tagName="h2"
                className="gii-section__title"
                allowedFormats={[]}
                placeholder={__('Heading', 'gii-blocks')}
                value={attributes.title}
                onChange={(v) => setAttributes({ title: v })}
            />
        </div>
        <RichText
            tagName="p"
            className="gii-section__text"
            allowedFormats={['core/bold', 'core/italic', 'core/link']}
            placeholder={__('Line below (optional)', 'gii-blocks')}
            value={attributes.text}
            onChange={(v) => setAttributes({ text: v })}
        />
    </div>
);

export default Edit;
