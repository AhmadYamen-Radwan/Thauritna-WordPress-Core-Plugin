import { registerPlugin } from "@wordpress/plugins";
import { PluginDocumentSettingPanel } from "@wordpress/editor";
import { useEntityProp } from "@wordpress/core-data";
import {
  DatePicker,
  TextControl,
  ToggleControl,
  SelectControl,
} from "@wordpress/components";
import { useSelect } from "@wordpress/data";
import "./editor.css";

// React Components, are JavaScript functions that return UI.
function StorySetting() {
  const postType = useSelect((select) => {
    const editor = select("core/editor");
    return editor.getCurrentPostType();
  });

  const [meta, setMeta] = useEntityProp("postType", "story", "meta");

  if (postType !== "story") {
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
      <label>Event Date</label>
      <DatePicker
        currentDate={meta._thauritna_event_date || null}
        onChange={(newDate) => {
          if (newDate) {
            const formattedDate = newDate.slice(0, 10);
            setMeta({ ...meta, _thauritna_event_date: formattedDate });
          } else {
            setMeta({ ...meta, _thauritna_event_date: "" });
          }
        }}
      />
      <TextControl
        label="Event Location"
        value={meta._thauritna_event_location || ""}
        onChange={(value) => {
          setMeta({
            ...meta,
            _thauritna_event_location: value,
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
  );
}

function MartyrSetting() {
  const postType = useSelect((select) => {
    const editor = select("core/editor");
    return editor.getCurrentPostType();
  });

  const [meta, setMeta] = useEntityProp("postType", "martyr", "meta");

  if (postType !== "martyr") {
    return null;
  }

  if (!meta) {
    return null;
  }

  return (
    <PluginDocumentSettingPanel
      name="thauritna-martyr-settings"
      title="Martyr Details"
    >
      <div className="thauritna-editor-section">
        <h3 className="thauritna-editor-section__title">
          Personal Information
        </h3>

        <label>Birth Date</label>
        <DatePicker
          currentDate={meta._thauritna_birth_date || null}
          onChange={(newDate) => {
            if (newDate) {
              const formattedDate = newDate.slice(0, 10);
              setMeta({ ...meta, _thauritna_birth_date: formattedDate });
            } else {
              setMeta({ ...meta, _thauritna_birth_date: "" });
            }
          }}
        />
        <TextControl
          label="Birth Place"
          value={meta._thauritna_birth_place || ""}
          onChange={(value) => {
            setMeta({
              ...meta,
              _thauritna_birth_place: value,
            });
          }}
        />
      </div>

      <div className="thauritna-editor-section">
        <h3 className="thauritna-editor-section__title">Death Information</h3>
        <label>Death Date</label>
        <DatePicker
          currentDate={meta._thauritna_death_date || null}
          onChange={(newDate) => {
            if (newDate) {
              const formattedDate = newDate.slice(0, 10);
              setMeta({ ...meta, _thauritna_death_date: formattedDate });
            } else {
              setMeta({ ...meta, _thauritna_death_date: "" });
            }
          }}
        />
        <TextControl
          label="Death Place"
          value={meta._thauritna_death_place || ""}
          onChange={(value) => {
            setMeta({
              ...meta,
              _thauritna_death_place: value,
            });
          }}
        />

        <TextControl
          label="Death Circumstances"
          value={meta._thauritna_death_circumstances || ""}
          onChange={(value) => {
            setMeta({
              ...meta,
              _thauritna_death_circumstances: value,
            });
          }}
        />
      </div>
    </PluginDocumentSettingPanel>
  );
}

function MissingPersonSetting() {
  const postType = useSelect((select) => {
    const editor = select("core/editor");
    return editor.getCurrentPostType();
  });

  const [meta, setMeta] = useEntityProp("postType", "missing_person", "meta");

  if (postType !== "missing_person") {
    return null;
  }

  if (!meta) {
    return null;
  }

  return (
    <PluginDocumentSettingPanel
      name="thauritna-missing-person-settings"
      title="Missing Person Details"
    >
      <label>Birth Date</label>
      <DatePicker
        currentDate={meta._thauritna_birth_date || null}
        onChange={(newDate) => {
          if (newDate) {
            const formattedDate = newDate.slice(0, 10);
            setMeta({ ...meta, _thauritna_birth_date: formattedDate });
          } else {
            setMeta({ ...meta, _thauritna_birth_date: "" });
          }
        }}
      />
      <label>Missing Date</label>
      <DatePicker
        currentDate={meta._thauritna_missing_date || null}
        onChange={(newDate) => {
          if (newDate) {
            const formattedDate = newDate.slice(0, 10);
            setMeta({ ...meta, _thauritna_missing_date: formattedDate });
          } else {
            setMeta({ ...meta, _thauritna_missing_date: "" });
          }
        }}
      />

      <TextControl
        label="Last Seen Location"
        value={meta._thauritna_last_seen_location || ""}
        onChange={(value) => {
          setMeta({ ...meta, _thauritna_last_seen_location: value });
        }}
      />

      <TextControl
        label="Last Seen Details"
        value={meta._thauritna_last_seen_details || ""}
        onChange={(value) => {
          setMeta({ ...meta, _thauritna_last_seen_details: value });
        }}
      />

      <TextControl
        label="Physical Description"
        value={meta._thauritna_physical_description || ""}
        onChange={(value) => {
          setMeta({ ...meta, _thauritna_physical_description: value });
        }}
      />

      <SelectControl
        label="Missing Status"
        value={meta._thauritna_missing_status || "missing"}
        options={[
          { label: "Missing", value: "missing" },
          { label: "Found Alive", value: "found_alive" },
          { label: "Found Deceased", value: "found_deceased" },
          { label: "Unknown", value: "unknown" },
        ]}
        onChange={(value) => {
          setMeta({ ...meta, _thauritna_missing_status: value });
        }}
      />
    </PluginDocumentSettingPanel>
  );
}

registerPlugin("thauritna-story-plugin", { render: StorySetting });
registerPlugin("thauritna-martyr-plugin", { render: MartyrSetting });
registerPlugin("thauritna-missing-person-plugin", { render: MissingPersonSetting });
