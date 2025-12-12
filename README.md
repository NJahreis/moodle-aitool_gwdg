# Moodle AI Tool - GWDG

## Description

The AI Tool for GWDG is a tool provider subplugin which can be used to integrate the Large Language Modles hosted by the Gesellschaft für wissenschaftliche Datenverarbeitung mbH Göttingen (GWDG). It allows to configure multiple instances of the tool in order to quickly switch between the models.
It is a fork of the ai_tool_telli plugin by Philipp Memmel and for most use cases the telli plugin can be used instead of this plugin.

## Installation

1. **Download**: Download the AI Tool.
2. **Install**: Place the plugin directory into your Moodle installation: `local/ai_manager/tools/gwdg`.
3. **Activate**: Activate the plugin via the Moodle admin panel.

## Configuration

In order to use the plugin you can either set a global API key or set one for each instance of the tool. Global settings can be found at 'admin/settings.php?section=aitool_gwdg'.
Using the management pane you can quickly test the connection to the /v1/models endpoint and check the available models.
