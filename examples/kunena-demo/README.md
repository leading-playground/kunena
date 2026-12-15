# Forum Lab sample installer

The [Playground recipe](../../site/deploys/kunena.json) installs this small Joomla file extension **after Kunena 7.1.2** in a fresh, single-user CLI installation. No manual installation is needed. The extension has no runtime plugin or public endpoint.

The installer uses Kunena’s sample data and menu builder. It gives Joomla’s temporary administrator identity to the sample post and restores the console identity immediately afterwards. The Playground importer rotates the administrator account when it creates a visitor’s copy.

Kunena 7.1.2 checks whether the categories table is empty before each sample insert. The first insert creates the section, so the two child inserts are skipped. The installer fills only those missing child records, using the original aliases, language strings, permissions and welcome post. Review this workaround when upgrading Kunena.

## Rebuild the package

From this directory on Linux, run `bash build.sh` with Info-ZIP installed. The script creates a deterministic ZIP and prints its SHA-256. Commit the package and its source together. Then put the immutable raw GitHub URL for that commit and the printed checksum in the recipe’s second extension entry.

Verify a fresh build from **Kunena Forum → Categories**. Open **Site**, then **Welcome Mat** and **Welcome to Kunena!**. The sample belongs to the local browser session.
