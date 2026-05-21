import IndexField from './components/IndexField'
import DetailField from './components/DetailField'
import FormField from './components/FormField'

Nova.booting((app, store) => {
  app.component('index-MapSearch', IndexField)
  app.component('detail-MapSearch', DetailField)
  app.component('form-MapSearch', FormField)
})
