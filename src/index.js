import { registerPlugin } from '@wordpress/plugins';
import { PluginDocumentSettingPanel } from '@wordpress/editor';
import { useEntityProp } from '@wordpress/core-data';
import { DatePicker, TextControl, ToggleControl } from '@wordpress/components';
import { useSelect } from '@wordpress/data';

// React Components, are JavaScript functions that return UI.
function StorySetting() {

  const postType = useSelect((select) => {
    const editor = select('core/editor');
    return editor.getCurrentPostType();
  });

  const [meta, setMeta] = useEntityProp(
    'postType',
    'story',
    'meta'
  );

  if (postType !== 'story') {
    return null;
  }

  if (!meta) {
    return null;
  }

  return (
    <PluginDocumentSettingPanel
      name="thauritna-story-settings"
      title="Story Details"
    >
      <p>Story metadata settings.</p>
      <DatePicker
        currentDate={meta._thauritna_event_date || null}
        onChange={(newDate) => {
          if (newDate) {
            const formattedDate = newDate.slice(0, 10);
            setMeta({ ...meta, _thauritna_event_date: formattedDate, });
          } else {
            setMeta({...meta, _thauritna_event_date: '',})
          }
        }}
      />
      <TextControl
        label="Event Location"
        value={meta._thauritna_event_location || ''}
        onChange={(value) => {
          setMeta({
            ...meta,
            _thauritna_event_location: value
          });
        }}
      />

      <ToggleControl
        label="Display Author"
        checked={Boolean(meta._thauritna_display_author)}
        onChange={(value) => {
          setMeta({ ...meta, _thauritna_display_author: value });
        }}
      />
    </PluginDocumentSettingPanel>
  )
}


registerPlugin('thauritna-story-plugin', {render: StorySetting});
