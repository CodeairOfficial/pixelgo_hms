/*
 * nicEdit - Micro Inline WYSIWYG
 * Copyright 2007-2008 Brian Kirchoff
 *
 * nicEdit is distributed under the terms of the MIT license
 * For more information visit http://nicedit.com/
 * Do not remove this copyright message
 */
var bkLib = bkLib || {};

bkLib.onDomLoaded = function(func) {
    if (document.addEventListener) {
        document.addEventListener('DOMContentLoaded', func, false);
    } else if (document.attachEvent) {
        document.attachEvent('onreadystatechange', function() {
            if (document.readyState === 'complete') {
                func();
            }
        });
    } else {
        window.onload = func;
    }
};

// Basic nicEditor constructor
function nicEditor(options) {
    this.options = options || {};
    this.fullPanel = this.options.fullPanel || false;
    return this;
}

nicEditor.prototype.panelInstance = function(id, options) {
    // Basic implementation - just return this for chaining
    return this;
};

// Export for global use
window.nicEditor = nicEditor;
window.bkLib = bkLib;