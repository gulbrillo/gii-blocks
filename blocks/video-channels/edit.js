import { __ } from '@wordpress/i18n';
import { InspectorControls, useBlockProps } from '@wordpress/block-editor';
import {
    Button,
    PanelBody,
    SelectControl,
    ToggleControl,
} from '@wordpress/components';
import ServerSideRender from '@wordpress/server-side-render';

import LazyTextControl from '../../scripts/LazyTextControl';

const Edit = ({ attributes, setAttributes }) => {
    const { title, subtitle, buttonText, buttonUrl, channels, order, layout, background, skipShorts } = attributes;
    const blockProps = useBlockProps();

    const updateChannel = (index, changes) =>
        setAttributes({ channels: channels.map((c, i) => (i === index ? { ...c, ...changes } : c)) });

    const moveChannel = (index, offset) => {
        const next = [...channels];
        const [moved] = next.splice(index, 1);
        next.splice(index + offset, 0, moved);
        setAttributes({ channels: next });
    };

    return (
        <>
            <InspectorControls>
                <PanelBody title={__('Texts', 'gii-blocks')}>
                    <LazyTextControl label={__('Heading', 'gii-blocks')} value={title} onCommit={(v) => setAttributes({ title: v })} />
                    <LazyTextControl label={__('Line below', 'gii-blocks')} value={subtitle} onCommit={(v) => setAttributes({ subtitle: v })} />
                    <LazyTextControl label={__('Button text', 'gii-blocks')} help={__('Empty hides it.', 'gii-blocks')} value={buttonText} onCommit={(v) => setAttributes({ buttonText: v })} />
                    <LazyTextControl label={__('Button link', 'gii-blocks')} value={buttonUrl} onCommit={(v) => setAttributes({ buttonUrl: v })} />
                </PanelBody>
                <PanelBody title={__('Channels', 'gii-blocks')}>
                    {channels.map((channel, index) => (
                        <div key={index} className="gii-videos-channel">
                            <LazyTextControl
                                label={__('YouTube or Twitch link', 'gii-blocks')}
                                placeholder="https://www.youtube.com/@name"
                                value={channel.url}
                                onCommit={(url) => updateChannel(index, { url, channelId: '' })}
                            />
                            <LazyTextControl label={__('Name', 'gii-blocks')} value={channel.name} onCommit={(name) => updateChannel(index, { name })} />
                            <LazyTextControl label={__('Tags, comma-separated', 'gii-blocks')} value={channel.tags} onCommit={(tags) => updateChannel(index, { tags })} />
                            <Button icon="arrow-up-alt2" label={__('Move up', 'gii-blocks')} disabled={index === 0} onClick={() => moveChannel(index, -1)} />
                            <Button icon="arrow-down-alt2" label={__('Move down', 'gii-blocks')} disabled={index === channels.length - 1} onClick={() => moveChannel(index, 1)} />
                            <Button variant="link" isDestructive onClick={() => setAttributes({ channels: channels.filter((c, i) => i !== index) })}>
                                {__('Remove', 'gii-blocks')}
                            </Button>
                        </div>
                    ))}
                    <Button variant="secondary" onClick={() => setAttributes({ channels: [...channels, { url: '', name: '', tags: '' }] })}>
                        {__('Add channel', 'gii-blocks')}
                    </Button>
                </PanelBody>
                <PanelBody title={__('Display', 'gii-blocks')}>
                    <SelectControl
                        label={__('Order', 'gii-blocks')}
                        value={order}
                        options={[
                            { label: __('As listed', 'gii-blocks'), value: 'manual' },
                            { label: __('Newest video first', 'gii-blocks'), value: 'newest' },
                        ]}
                        onChange={(v) => setAttributes({ order: v })}
                    />
                    <SelectControl
                        label={__('Layout', 'gii-blocks')}
                        value={layout}
                        options={[
                            { label: __('One row, scrolls', 'gii-blocks'), value: 'row' },
                            { label: __('Grid', 'gii-blocks'), value: 'grid' },
                        ]}
                        onChange={(v) => setAttributes({ layout: v })}
                    />
                    <SelectControl
                        label={__('Background', 'gii-blocks')}
                        value={background}
                        options={[
                            { label: __('Light blue', 'gii-blocks'), value: 'light' },
                            { label: __('Dark', 'gii-blocks'), value: 'dark' },
                        ]}
                        onChange={(v) => setAttributes({ background: v })}
                    />
                    <ToggleControl label={__('Skip YouTube Shorts', 'gii-blocks')} checked={skipShorts} onChange={(v) => setAttributes({ skipShorts: v })} />
                </PanelBody>
            </InspectorControls>
            <div {...blockProps}>
                <div className="gii-videos-preview">
                    <ServerSideRender block="gii-blocks/video-channels" attributes={attributes} httpMethod="POST" />
                </div>
            </div>
        </>
    );
};

export default Edit;
