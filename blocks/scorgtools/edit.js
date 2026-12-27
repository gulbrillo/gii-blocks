import { __ } from '@wordpress/i18n';
import { InspectorControls, useBlockProps } from '@wordpress/block-editor';
import { PanelBody, RangeControl } from '@wordpress/components';
import ServerSideRender from '@wordpress/server-side-render';

import LazyTextControl from '../../scripts/LazyTextControl';

const Edit = ({ attributes, setAttributes }) => {
    const { steps, eventsCount } = attributes;
    const blockProps = useBlockProps();

    const text = (name, label, props = {}) => (
        <LazyTextControl label={label} value={attributes[name]} onCommit={(v) => setAttributes({ [name]: v })} {...props} />
    );

    const stepText = (index, name, label, props = {}) => (
        <LazyTextControl
            label={label}
            value={steps[index][name]}
            onCommit={(v) => setAttributes({ steps: steps.map((step, i) => (i === index ? { ...step, [name]: v } : step)) })}
            {...props}
        />
    );

    return (
        <>
            <InspectorControls>
                <PanelBody title={__('Texts', 'gii-blocks')}>
                    {text('title', __('Heading', 'gii-blocks'))}
                    {text('subtitle', __('Intro', 'gii-blocks'), { multiline: true })}
                    {text('note', __('Note below the button', 'gii-blocks'))}
                </PanelBody>
                <PanelBody title={__('Button', 'gii-blocks')} initialOpen={false}>
                    {text('buttonText', __('Text', 'gii-blocks'))}
                    {text('buttonUrl', __('Link', 'gii-blocks'), { help: __('The ops link here too.', 'gii-blocks') })}
                </PanelBody>
                <PanelBody title={__('Next ops', 'gii-blocks')}>
                    <p>{__('Every Discord event made by the SC Org Tools bot. Checked every 10 minutes.', 'gii-blocks')}</p>
                    {text('eventsTitle', __('Heading', 'gii-blocks'))}
                    <RangeControl
                        label={__('Ops to show', 'gii-blocks')}
                        min={1}
                        max={8}
                        value={eventsCount}
                        onChange={(v) => setAttributes({ eventsCount: v })}
                    />
                    {text('eventsHide', __('Hide ops with these words', 'gii-blocks'), { help: __('Comma-separated. Everyone can see the ops listed here, including their titles.', 'gii-blocks') })}
                </PanelBody>
                {steps.map((step, index) => (
                    <PanelBody key={step.key} title={step.title || __('Hidden step', 'gii-blocks')} initialOpen={false}>
                        {stepText(index, 'title', __('Heading', 'gii-blocks'), { help: __('Empty hides this step.', 'gii-blocks') })}
                        {stepText(index, 'subtitle', __('Line below', 'gii-blocks'))}
                        {stepText(index, 'text', __('Text', 'gii-blocks'), { multiline: true })}
                        {step.key !== 'rank' && stepText(index, 'tags', __('Tags, comma-separated', 'gii-blocks'))}
                    </PanelBody>
                ))}
            </InspectorControls>
            <div {...blockProps}>
                <div className="gii-org-preview">
                    <ServerSideRender block="gii-blocks/scorgtools" attributes={attributes} httpMethod="POST" />
                </div>
            </div>
        </>
    );
};

export default Edit;
