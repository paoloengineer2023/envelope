function printSpecial()
{

        if (document.getElementById != null)
        {
                var gAutoPrint = true; // Flag for whether or not to automatically call the print function
                var html = '<HTML>\n<title>\n';

                if (document.getElementsByTagName != null)
                {
                        var headTags = document.getElementsByTagName("title");
                        if (headTags.length > 0)
                                html += headTags[0].innerHTML;
                }

                html += '\n</ti' + 'tle>\n<BODY ><div align=center>\n';

                var printReadyElem = document.getElementById("printReady");

                if (printReadyElem != null)
                {
                                html += printReadyElem.innerHTML;
                }
                else
                {
                        alert("Could not find the printReady section in the HTML");
                        return;
                }

                html += '<script>if (document.getElementById("T")) document.getElementById("T").background=\'\';</script>\n</BO' + 'DY>\n</HT' + 'ML>';

                var printWin = window.open("","printSpecial");
                printWin.document.open();
                printWin.document.write(html);
                printWin.document.close();
                if (gAutoPrint)
                        printWin.print();
        }
        else
        {
                alert("Sorry, the print ready feature is only available in modern browsers.");
        }
}