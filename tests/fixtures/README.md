# Where these come from

Downloaded on December 24, 2026 from the schemas behind the FedEx documentation of the
[Track API](https://developer.fedex.com/api/en-us/catalog/track/v1/docs.html) and the
[Authorization API](https://developer.fedex.com/api/en-us/catalog/authorization/v1/docs.html).

- `track-400.json` to `track-503.json` and `oauth-401.json`: the example answers, word for word.
- `track-200.json` and `oauth-200.json`: FedEx gives no complete example of a success. These join
  the example value of every field in the schema, unchanged. That is why the parcel has an error and
  a delivery date at once, and why `alerts` and `value` are strings although the schema says list.

None of them is a recorded answer. The token is the shortened one from the documentation.
