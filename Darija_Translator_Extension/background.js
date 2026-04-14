// Create the context menu when the extension is installed
chrome.runtime.onInstalled.addListener(() => {
    chrome.contextMenus.create({
        id: "translate-to-darija",
        title: "Translate to Darija",
        contexts: ["selection"] // Only show when text is highlighted
    });
});

// Listen for when the user clicks the context menu item
chrome.contextMenus.onClicked.addListener((info, tab) => {
    if (info.menuItemId === "translate-to-darija") {
        // Save the selected text to storage so the side panel can find it
        chrome.storage.session.set({ selectedText: info.selectionText });

        // Open the side panel for the current window
        chrome.sidePanel.open({ windowId: tab.windowId });
    }
});